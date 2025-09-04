<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\Notification;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Response;
use Google\Auth\HttpHandler\HttpHandlerFactory;
use Google\Auth\Credentials\ServiceAccountCredentials;

class FirebaseHelper
{
    private static function getFirebaseAccessToken()
    {
        $credentialsFilePath = base_path('firebase.json');

        $project_id = 'property-rbs';

            $url = 'https://fcm.googleapis.com/v1/projects/'.$project_id.'/messages:send';
            $scope = 'https://www.googleapis.com/auth/firebase.messaging';
            $creadentials = new ServiceAccountCredentials($scope, $credentialsFilePath);
            $fcm_token = $creadentials->fetchAuthToken(HttpHandlerFactory::build());


        return $fcm_token['access_token'] ?? null;
    }

    private static function sendNotification($accessToken, $data)
    {
        $project_id = 'property-rbs';

        $apiUrl = 'https://fcm.googleapis.com/v1/projects/'.$project_id.'/messages:send';
        $headers = [
            "Authorization: Bearer $accessToken",
            'Content-Type: application/json'
        ];

        $payload = json_encode(['message' => $data]);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POSTFIELDS => $payload,
        ]);

        $result = curl_exec($ch);
        $responseCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        // dd($result);
        return $responseCode;
    }

    public static function pushNotification($titleEn, $titleAr, $bodyEn, $bodyAr, $isManual, $isGeneral, $userIds = null)
    {
        $accessToken = self::getFirebaseAccessToken();
        if (!$accessToken) {
            return Response::json(['error' => 'Failed to retrieve access token'], 500);
        }
        if (!$isGeneral) {
            $data = self::prepareNotificationData($titleEn, $titleAr, $bodyEn, $bodyAr, $userIds);
        } else {
            $data = self::createNotificationPayloadTopic($titleEn, $titleAr, $bodyEn, $bodyAr);
        }
        $responseCodes = [];
        foreach ($data as $notificationData) {
            $responseCode = self::sendNotification($accessToken, $notificationData);
            $responseCodes[] = $responseCode;
        }
        if (in_array(200, $responseCodes)) {
            self::storeNotification($titleEn, $titleAr, $bodyEn, $bodyAr, $isManual, $isGeneral, $userIds);
            return true;
        }
        return false;
    }

    private static function prepareNotificationData($titleEn, $titleAr, $bodyEn, $bodyAr, $userIds,$token_type='device_token')
    {
        //token_type == device_token or web_token
        $data = [];
        if (is_array($userIds)) {
            $users = User::whereIn('id', $userIds)->whereNotNull($token_type)->get();
            foreach ($users as $user) {
                $data[] = self::createNotificationPayload($titleEn, $titleAr, $bodyEn, $bodyAr, $user->$token_type);
            }
        } else {
            $user = User::find($userIds);
            if ($user && $user->$token_type) {
                $data[] = self::createNotificationPayload($titleEn, $titleAr, $bodyEn, $bodyAr, $user->$token_type);
            }
        }
        return $data;
    }

    private static function createNotificationPayload($titleEn, $titleAr, $bodyEn, $bodyAr, $deviceToken)
    {

        return [

            'data' => [
                'title_en' => $titleEn,
                'title_ar' => $titleAr,
                'body_en' => $bodyEn,
                'body_ar' => $bodyAr,
            ],
            'token' => $deviceToken,
            'android'=>[
                'notification'=>[
                    'image'=>''
                ]
            ],
            'apns'=>[
                'payload'=>[
                    'aps'=>[
                       'mutable-content'=>1
                    ]
                    ],
                'fcm_options'=>[
                    'image'=>''
                ],
            ],

        ];
    }
    private static function createNotificationPayloadTopic($titleEn, $titleAr, $bodyEn, $bodyAr)
    {

        return [
            'message' => [
                'data' => [
                    'title_en' => $titleEn,
                    'title_ar' => $titleAr,
                    'body_en' => $bodyEn,
                    'body_ar' => $bodyAr,
                ],
                'topic' => 'all',

                'android'=>[
                    'notification'=>[
                        'image'=>''
                    ]
                ],
                'apns'=>[
                    'payload'=>[
                        'aps'=>[
                           'mutable-content'=>1
                        ]
                        ],
                    'fcm_options'=>[
                        'image'=>''
                    ],
                ],

            ],
        ];
    }

    private static function storeNotification($titleEn, $titleAr, $bodyEn, $bodyAr, $isManual, $isGeneral, $userIds=null)
    {
        $notification = Notification::create([
            'title_en' => $titleEn,
            'title_ar' => $titleAr,
            'description_en' => $bodyEn,
            'description_ar' => $bodyAr,
            'is_general' => $isGeneral,
            'is_manual' => $isManual,
        ]);
        if (!$isGeneral) {
            $usersIds = is_int($userIds) ? [$userIds] : $userIds;
            foreach ($usersIds as $userId) {
                UserNotification::create([
                    'notification_id' => $notification->id,
                    'user_id' => $userId,
                ]);
            }
        }
    }
}
