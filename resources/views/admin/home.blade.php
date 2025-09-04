@extends('admin.layouts.master')

@section('title', 'Home Page')
@push('styles')
    <style>
        i {
            cursor: pointer;
        }
    </style>
@endpush
@section('content')
    <!-- MAIN-CONTENT -->

    <div class="main-content app-content">


        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Home Page</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Home Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- Page Header Close -->

            <!-- Start::row-1 -->
            <div class="row">
                <div class="col-12 col-md-6 col-lg-3 mb-4">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-primary">
                                        <i class="las la-building fs-20"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Properties</p>
                                            <h4 class="fw-semibold mt-1 "><span
                                                    class="count">{{ $propertiesCount ?? 0 }}</span></h4>
                                        </div>
                                        <div>

                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <div>
                                            <a class="text-primary" href="{{ route('property.index') }}">View All<i
                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3 mb-4">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-secondary">
                                        <i class="las la-user fs-20"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Customers</p>
                                            <h4 class="fw-semibold mt-1"><span
                                                    class="count">{{ $customersCount ?? 0 }}</span></h4>
                                        </div>
                                        <div>

                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <div>
                                            <a class="text-secondary" href="{{ route('customer.index') }}">View All<i
                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3 mb-4">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-success">
                                        <i class="las la-user-friends fs-20"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Brokers</p>
                                            <h4 class="fw-semibold mt-1"><span
                                                    class="count">{{ $brokersCount ?? 0 }}</span></h4>
                                        </div>
                                        <div>

                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <div>
                                            <a class="text-success" href="{{ route('broker.index') }}">View All<i
                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3 mb-4">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div>
                                    <span class="avatar avatar-md avatar-rounded bg-warning">
                                        <i class="las la-wallet fs-20"></i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <p class="text-muted mb-0">Subscriptions</p>
                                            <h4 class="fw-semibold mt-1"><span
                                                    class="count">{{ $totalAmount ?? 0 }}</span><span
                                                    style="font-size: 10px">$</span></h4>
                                        </div>
                                        <div>

                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <div>
                                            <a class="text-success" href="{{ route('subscription.index') }}">View All<i
                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!--End::row-1 -->
            <div class="row mb-3">
                <div class="col-6">
                    <div class="bg-white" id="stacked-bar" style="width: 100%; height: 350px; border-radius:10px">
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-white" id="pie-chart" style="width: 100%; height: 350px; border-radius:10px">
                    </div>
                </div>
            </div>

            <!-- Start::row-2 -->
            <div class="row">
                <div class="col-xl-9">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Best 5 Brokers
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover text-nowrap table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Trade Name</th>
                                            <th scope="col">Number of Properties</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($bestBrokers as $index => $broker)
                                            <tr>
                                                <th scope="row">
                                                    {{ $index + 1 }}
                                                </th>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="ms-2">
                                                            {{ $broker->name }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>{{ $broker->trade_name ?? '-' }}</td>
                                                <td>
                                                    {{ $broker->property_count }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Properties By City
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0 analytics-visitors-countries">
                                @foreach ($cities as $cityTitle => $propertyCount)
                                    <li>
                                        <div class="d-flex align-items-center">
                                            <div class="lh-1">
                                                <span class="avatar avatar-sm avatar-rounded text-default">
                                                </span>
                                            </div>
                                            <div class="ms-3 flex-fill lh-1">
                                                <span class="fs-12">{{ $cityTitle }}</span>
                                            </div>
                                            <div>
                                                <span class="text-default badge bg-light fw-semibold mt-2">{{ $propertyCount }}</span>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- End::row-2 -->

        </div>
    </div>


    </div>
    <!-- END MAIN-CONTENT -->
@endsection
@push('scripts')
    @include('firebase_scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        $(document).ready(function() {
            // Stacked bar chart options
            var monthlyRevenue = @json(array_values($monthlyRevenue));
            var months = @json(array_keys($monthlyRevenue));

            var barChartOptions = {
                series: [{
                    name: 'Total Revenue',
                    data: monthlyRevenue
                }],
                chart: {
                    type: 'bar',
                    height: 350
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: months.map(month => {
                        return new Date(0, month - 1).toLocaleString('en-US', {
                            month: 'short'
                        });
                    })
                },
                yaxis: {
                    title: {
                        text: '$'
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return "$ " + val.toFixed(2) + " thousands"
                        }
                    }
                }
            };

            var barChart = new ApexCharts(document.querySelector("#stacked-bar"), barChartOptions);
            barChart.render();

            var propertyCategoryData = @json($propertyCategoryData);

            var options = {
                series: Object.values(propertyCategoryData),
                labels: Object.keys(propertyCategoryData),
                chart: {
                    type: 'donut',
                    height: 350
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 100
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            var chart = new ApexCharts(document.querySelector("#pie-chart"), options);
            chart.render();
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.count').each(function() {
                $(this).prop('Counter', 0).animate({
                    Counter: $(this).text()
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function(now) {
                        $(this).text(Math.ceil(now));
                    }
                });
            });

        });
    </script>
@endpush
