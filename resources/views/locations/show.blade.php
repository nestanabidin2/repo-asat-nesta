@extends('be.master')
@section('menu')
@include('be.menu')
@endsection

@section('main')
<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
  <div class="container-fluid py-1 px-3">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{$title}}</li>
      </ol>
      <h6 class="font-weight-bolder mb-0">Detail {{$title}}</h6>
      <a class="btn btn-success btn-sm mb-0 me-3" href="{{route('Locations.index')}}">Back to List</a>
    </nav>
  </div>
</nav>
<!-- End Navbar -->

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <h6>Detail Book Information</h6>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <tbody>
                <tr>
                  <td class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">location</td>
                  <td class="text-sm font-weight-bold">{{ $data->location_name }}</td>
                </tr>
                <tr>
                  <td class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">max motorcycle</td>
                  <td class="text-sm font-weight-bold">{{ $data->max_motorcycle }}</td>
                </tr>
                <tr>
                  <td class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">max car</td>
                  <td class="text-sm font-weight-bold">{{ $data->max_car }}</td>
                </tr>
                <tr>
                  <td class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">max other</td>
                  <td class="text-sm font-weight-bold">{{ $data->max_other }}</td>
                </tr>
                <tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection