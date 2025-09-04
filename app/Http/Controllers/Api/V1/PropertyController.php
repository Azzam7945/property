<?php

namespace App\Http\Controllers\Api\V1;

use Exception;
use App\Models\User;
use App\Models\Property;
use App\Helpers\FileHelper;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\PropertyRequest;
use App\Http\Resources\V1\PropertyResource;
use App\Http\Resources\V1\PropertyListResource;

class PropertyController extends Controller
{
    public function getByCategory(Request $request, $categoryId)
    {
        $take = $request->take;
        $page = $request->page - 1;
        $properties = Property::where(['category_id' => $categoryId, 'status_id' => Property::STATUS_ACCEPT])->with('media')->orderBy('id', 'DESC')->skip($page * $take)->take($take)->get();
        $count = $properties->count();
        return $this->successResponse(
            __('data_reterived_successfully'),
            [
                'properties' => PropertyListResource::collection($properties),
                'paginate' => [
                    'current_page' => $page,
                    'per_page' => (int) $take,
                    'total' => ceil($count / $take)
                ],
            ]
        );
    }
    public function details($id)
    {
        $property = Property::with('media', 'category', 'user', 'status', 'city', 'area', 'features')->find($id);
        if (!$property)
            return $this->errorResponse(__('not_found'));
        if ($property->user_id != auth()->id())
            $property->increment('views_count');
        return $this->successResponse('Success', ['property' => new PropertyResource($property)]);
    }


    public function addProperty(PropertyRequest $request)
    {

        $user = auth()->user();


        /*  // Calculate the number of properties the user has posted this month
        $currentMonthPropertiesCount = Property::where('user_id', $user->id)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();*/

        // الحصول على الاشتراك الحالي
        $subscription = $user->subscriptions()
            ->where('status_id', Subscription::STATUS_ACCEPT)
            ->latest('id')
            ->first();

        // إذا لم يكن هناك اشتراك نشط، استخدام الحد المجاني
        $subscriptionLimit = $subscription ? $subscription->plan->post_count : 0;

        // إذا كان هناك اشتراك، الحصول على تاريخ بداية الاشتراك الحالي
        $subscriptionStartDate = $subscription ? $subscription->created_at : null;

        $currentMonthPropertiesQuery = Property::where('user_id', $user->id)
            //->where('status_id', Property::STATUS_ACCEPT)

            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'));

        // إذا كان هناك اشتراك نشط، نتحقق من العقارات المنشورة بعد تاريخ تفعيل الاشتراك فقط
        if ($subscriptionStartDate) {
            $currentMonthPropertiesQuery->where('created_at', '>=', $subscriptionStartDate);
        }

        $currentMonthPropertiesCount = $currentMonthPropertiesQuery->count();


        // إذا كان الدور Broker، يجب عليه تفعيل اشتراك

        if ($user->role === 'broker' && !$subscription) {
            return $this->errorResponse('As a broker, you need to activate a subscription to add properties.', 403);
        }


        $freeLimit = 4;
        $subscriptionLimit = $subscription ? $subscription->plan->post_count : ($user->role === 'broker' ? 0 : $freeLimit);

        if ($currentMonthPropertiesCount >= $subscriptionLimit) {
            $user->subscriptions()->update(['status_id' => Subscription::STATUS_PENDING]);

            return $this->errorResponse('You have reached the maximum number of properties you can add this month. Please upgrade your subscription to add more properties.', 403);
        }

        $data = $request->validated();
        DB::beginTransaction();
        try {
            $property = Property::create([
                'user_id' => auth()->id(),
                'status_id' => Property::STATUS_PENDING,
                'address' => $data['address'],
                'cities_id' => $data['cities_id'],
                'area_id' => $data['area_id'],
                'category_id' => $data['category_id'],
                'size' => $data['size'],
                'type' => $data['type'],
                'num_bedrooms' => $data['num_bedrooms'],
                'num_bathrooms' => $data['num_bathrooms'],
                'description' => $data['description'],
                'price' => $data['price'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
            ]);
            if (!empty($request->input('feature_ids'))) {
                $property->features()->attach($request->input('feature_ids'));
            }
            $files = $request->input('files', []);
            $mediaData = array_map(function ($file) {
                return [
                    'file' => $file['file'],
                    'type' => $file['type'],
                ];
            }, $files);
            $property->media()->createMany($mediaData);
            DB::commit();
            return $this->successResponse('Property added successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Failed to add property: ' . $e->getMessage(), 500);
        }
    }







    public function updateProperty(PropertyRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $property = Property::findOrfail($id);

            if ($property->status_id == Property::STATUS_ACCEPT) {
                return $this->errorResponse('Cannot update property with accepted status.', 403);
            }

            $property->update([
                'user_id' => auth()->id(),
                'status_id' => Property::STATUS_PENDING,
                'address' => $request->address,
                'cities_id' => $request->cities_id,
                'area_id' => $request->area_id,
                'category_id' => $request->category_id,
                'size' => $request->size,
                'type' => $request->type,
                'num_bedrooms' => $request->num_bedrooms,
                'num_bathrooms' => $request->num_bathrooms,
                'description' => $request->description,
                'price' => $request->price,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,

            ]);
            if (!empty($request->input('feature_ids'))) {
                $property->features()->sync($request->input('feature_ids'));
            }
            // Update media files
            $files = $request->input('files', []);
            $property->media()->delete();
            $mediaData = array_map(function ($file) {
                return [
                    'file' => $file['file'],
                    'type' => $file['type'],
                ];
            }, $files);
            $property->media()->createMany($mediaData);
            DB::commit();
            return $this->successResponse('Property updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Failed to update property: ' . $e->getMessage(), 500);
        }
    }



    public function topViews()
    {
        $properties = Property::orderBy('views_count', 'DESC')->limit('10')->get();
        return $this->successResponse('success', ['properties' => PropertyListResource::collection($properties)]);
    }

    public function getall(Request $request)
    {
        $take = $request->take;
        $page = $request->page - 1;
        $properties = Property::with(['city', 'area', 'status', 'media'])
        ->where('status_id', Property::STATUS_ACCEPT)
        ->skip($page * $take)
        ->take($take)
        ->get();
        $count = Property::where('status_id', Property::STATUS_ACCEPT)->count();
        return $this->successResponse(
            __('data_reterived_successfully'),
            [
                'properties' => PropertyListResource::collection($properties),
                'paginate' => [
                    'current_page' => $page + 1, // Adjust page for the correct response
                    'per_page' => (int) $take,
                    'total' => ceil($count / $take)
                ],
            ]
        );
    }





    public function getbybroker(Request $request, $userId)
    {

        $properties = property::where(['user_id' => $userId, 'status_id' => Property::STATUS_ACCEPT])->get();
        return $this->successResponse('success', ['property' => PropertyListResource::collection($properties)]);
    }




    public function myproperty()
    {


        $user = auth()->user();
        $properties = $user->property;
        return $this->successResponse('success', ['property' => PropertyListResource::collection($properties)]);
    }

    public function filterProperties(Request $request)
    {
        $query = Property::query();


        $query->where('status_id', Property::STATUS_ACCEPT);

        $categoryId = $request->input('category_id');
        if ($request->has('city_id')) {
            $query->where('cities_id', $request->city_id);
        }
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('area_id')) {
            $areas = json_decode($request->area_id, true);
            $query->whereIn('area_id', $areas);
        }
        if ($request->has('price_min') && $request->has('price_max')) {
            $query->whereBetween('price', [$request->price_min, $request->price_max]);
        }
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        if ($request->has('size_min') && $request->has('size_max')) {

            $query->whereBetween('size', [$request->size_min, $request->size_max]);
        }
        if ($request->has('num_bedrooms')) {
            $query->where('num_bedrooms', $request->num_bedrooms);
        }
        if ($request->has('num_bathrooms')) {
            $query->where('num_bathrooms', $request->num_bathrooms);
        }
        $take = $request->take ?? 10;
        $page = ($request->page ?? 1) - 1;
        $properties = $query->with('media')->orderBy('id', 'DESC')->skip($page * $take)->take($take)->get();
        $total = $query->count();
        return $this->successResponse(
            __('data_reterived_successfully'),
            [
                'properties' => PropertyListResource::collection($properties),
                'paginate' => [
                    'current_page' => $page,
                    'per_page' => (int)$take,
                    'total' => ceil($total / $take),
                ],
            ]
        );
    }
    public function uploadFile(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|mimes:png,jpg,jpeg,webp,svg,m4a,mp4,mov',
        ]);
        if ($request->hasFile('files'))
            $files = [];
        foreach ($request->file('files') as $file) {
            $files[] = FileHelper::upload('files', $file);
        }
        return $this->successResponse('success', ['files' => $files]);
    }
}
