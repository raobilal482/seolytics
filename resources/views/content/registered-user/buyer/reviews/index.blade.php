@php
    $from = now()->subDays(7);
    $to = now();
    $model = Auth::user();
    // dump($data);
@endphp
@extends('layouts/layoutMaster')
@section('title', 'Site List - Apps')
@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-ecommerce.css')}}" />
@endsection

@section('page-script')
{{-- <script src="{{asset('assets/js/app-ecommerce-reviews.js')}}"></script> --}}
<script src="{{asset('assets/js/seolytics-buyer-reviews.js')}}"></script>
<script src="{{asset('assets/js/extended-ui-star-ratings.js')}}"></script>

@endsection

@section('content')


<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Seller / </span>Manage Reviews
</h4>

<div class="row mb-4 g-4">
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-body row widget-separator">
        <div class="col-sm-5 border-shift border-end">
          <h2 class="text-primary">{{ round($model->reviews->avg('rating'),2) }} <i class='bx bxs-star mb-2 ms-1'></i></h2>
          <p class="fw-medium mb-1">Total {{ $model->reviews->count() }} reviews</p>
          <p class="text-muted">All reviews are from genuine customers</p>
          <span class="badge bg-label-primary p-2 mb-3 mb-sm-0">+{{$model->numberOfRatings($from,$to)}} This Week</span>
          <hr class="d-sm-none">
        </div>

        <div class="col-sm-7 gy-1 text-nowrap d-flex flex-column justify-content-between ps-4 gap-2 pe-3">
          <div class="d-flex align-items-center gap-3">
            <small>5 Star</small>
            <div class="progress w-100" style="height:10px;">
              <div class="progress-bar bg-primary" role="progressbar" style='width: {{ App\Helpers\Helpers::percentage($model,5)  }}' aria-valuenow="61.50" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <small class="w-px-20 text-end">{{ $model->reviews->where('rating',5)->count() }}</small>
          </div>
          <div class="d-flex align-items-center gap-3">
            <small>4 Star</small>
            <div class="progress w-100" style="height:10px;">
              <div class="progress-bar bg-primary" role="progressbar" style="width: {{ App\Helpers\Helpers::percentage($model,4)  }}" aria-valuenow="24" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <small class="w-px-20 text-end">{{ $model->reviews->where('rating',4)->count() }}</small>
          </div>
          <div class="d-flex align-items-center gap-3">
            <small>3 Star</small>
            <div class="progress w-100" style="height:10px;">
              <div class="progress-bar bg-primary" role="progressbar" style="width: {{ App\Helpers\Helpers::percentage($model,3)  }}" aria-valuenow="12" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <small class="w-px-20 text-end">{{ $model->reviews->where('rating',3)->count() }}</small>
          </div>
          <div class="d-flex align-items-center gap-3">
            <small>2 Star</small>
            <div class="progress w-100" style="height:10px;">
              <div class="progress-bar bg-primary" role="progressbar" style="width: {{ App\Helpers\Helpers::percentage($model,2)  }}" aria-valuenow="7" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <small class="w-px-20 text-end">{{ $model->reviews->where('rating',2)->count() }}</small>
          </div>
          <div class="d-flex align-items-center gap-3">
            <small>1 Star</small>
            <div class="progress w-100" style="height:10px;">
              <div class="progress-bar bg-primary" role="progressbar" style="width: {{ App\Helpers\Helpers::percentage($model,1)  }}" aria-valuenow="2" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <small class="w-px-20 text-end">{{ $model->reviews->where('rating',1)->count() }}</small>
          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-body row">
        <div class="col-sm-5">
          <div class="mb-5">
            <h4 class="mb-2 text-nowrap">Reviews statistics</h4>
            @php
            $percentage=0;
            if ($model->reviews->count()!=0) {
              # code...
              $percentage = ($model->numberOfRatings($from, $to)/$model->reviews->count())*100;
            }
            @endphp
            <p class="mb-0"> <span class="me-2">{{$model->numberOfRatings($from, $to)}} New reviews</span> <span class="badge bg-label-success">+{{ $percentage }}% </span></p>
          </div>

          <div>
            <h5 class="mb-2 fw-normal">
              @php
              $percent_positive_reviews=0;
                if ($model->reviews->count()!=0) {

                      $positive_reviews = $model->reviews->where('rating','>=','3.5')->count();
                      $percent_positive_reviews = ($positive_reviews/$model->reviews->count())*100;
                }
              @endphp
              <span class="text-success me-1">{{ round($percent_positive_reviews)}}%</span>Positive reviews
            </h5>
            <small class="text-muted">Weekly Report</small>
          </div>
        </div>
        <div class="col-sm-7 d-flex justify-content-sm-end align-items-end">
          <div id="reviewsChart"></div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- review List Table -->
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-review table">
      <thead>
        <tr>
          <th></th>
          <th></th>
          {{-- <th>Product</th> --}}
          <th class="text-nowrap">Buyer</th>
          <th>Review</th>
          <th>Date</th>
          <th class="text-nowrap">Actions</th>
          {{-- <th>Actions</th> --}}
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection
@push('script')
  <script>
    // apex-chart


(function () {
  const d =new Date().getDay();
  const data = '{{ json_encode($data) }}';
  console.log(d)
  let cardColor, shadeColor, labelColor, headingColor;
  if (isDarkStyle) {
    cardColor = config.colors_dark.cardColor;
    labelColor = config.colors_dark.textMuted;
    headingColor = config.colors_dark.headingColor;
    shadeColor = 'dark';
  } else {
    cardColor = config.colors.cardColor;
    labelColor = config.colors.textMuted;
    headingColor = config.colors.headingColor;
    shadeColor = '';
  }

  // Visitor Bar Chart
  // --------------------------------------------------------------------
  const visitorBarChartEl = document.querySelector('#reviewsChart'),
    visitorBarChartConfig = {
      chart: {
        height: 160,
        width: 190,
        type: 'bar',
        toolbar: {
          show: false
        }
      },
      plotOptions: {
        bar: {
          barHeight: '75%',
          columnWidth: '40%',
          startingShape: 'rounded',
          endingShape: 'rounded',
          borderRadius: 5,
          distributed: true
        }
      },
      grid: {
        show: false,
        padding: {
          top: -25,
          bottom: -12
        }
      },
      colors: [
        d==1 ? config.colors.success : config.colors_label.success,
        d==2 ? config.colors.success : config.colors_label.success,
        d==3 ? config.colors.success : config.colors_label.success,
        d==4 ? config.colors.success : config.colors_label.success,
        d==5 ? config.colors.success : config.colors_label.success ,
        d==6 ? config.colors.success : config.colors_label.success,
        d==0 ? config.colors.success : config.colors_label.success,

      ],
      dataLabels: {
        enabled: false
      },
      series: [
        {
          data: JSON.parse(data)
        }
      ],
      legend: {
        show: false
      },
      xaxis: {
        categories: ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
        axisBorder: {
          show: false
        },
        axisTicks: {
          show: false
        },
        labels: {
          style: {
            colors: labelColor,
            fontSize: '13px'
          }
        }
      },
      yaxis: {
        labels: {
          show: false
        }
      },
      responsive: [
        {
          breakpoint: 0,
          options: {
            chart: {
              width: '100%'
            },
            plotOptions: {
              bar: {
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 1440,
          options: {
            chart: {
              height: 150,
              width: 190,
              toolbar: {
                show: false
              }
            },
            plotOptions: {
              bar: {
                borderRadius: 6,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 1400,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 6,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 1200,
          options: {
            chart: {
              height: 130,
              width: 190,
              toolbar: {
                show: false
              }
            },
            plotOptions: {
              bar: {
                borderRadius: 6,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 992,
          chart: {
            height: 150,
            width: 190,
            toolbar: {
              show: false
            }
          },
          options: {
            plotOptions: {
              bar: {
                borderRadius: 5,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 883,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 5,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 768,
          options: {
            chart: {
              height: 150,
              width: 190,
              toolbar: {
                show: false
              }
            },
            plotOptions: {
              bar: {
                borderRadius: 4,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 576,
          options: {
            chart: {
              width: '100%',
              height: '200',
              type: 'bar'
            },
            plotOptions: {
              bar: {
                borderRadius: 6,
                columnWidth: '30% '
              }
            }
          }
        },
        {
          breakpoint: 420,
          options: {
            plotOptions: {
              chart: {
                width: '100%',
                height: '200',
                type: 'bar'
              },
              bar: {
                borderRadius: 3,
                columnWidth: '30%'
              }
            }
          }
        }
      ]
    };
  if (typeof visitorBarChartEl !== undefined && visitorBarChartEl !== null) {
    const visitorBarChart = new ApexCharts(visitorBarChartEl, visitorBarChartConfig);
    visitorBarChart.render();

  }

})();

  </script>
@endpush
