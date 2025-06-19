@extends('layouts.app')

@section('content')
    <section class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="page-header">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5 class="m-b-10">JKR Hulu Langat</h5>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.html"><i
                                                            class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inventory/</a></li>
                                                <li class="breadcrumb-item"><a href="#!">Generate Report</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Please select the necessary filters</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($message = Session::get('success'))
                                            <div class="alert alert-success" role="alert">
                                                {{ $message }}
                                            </div>
                                        @endif

                                        @if ($message = Session::get('error'))
                                            <div class="alert alert-danger" role="alert">
                                                {{ $message }}
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger" role="alert">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <!-- <form> -->
                                        <form action="{{ route('report.laporan') }}" method="POST">
                                            @csrf
                                            <div class="form-row">
                                                <div class="col-sm-6">
                                                    <label for="date_start">Tarikh Mula</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="date" class="form-control" id="trkhmula"
                                                                name="trkhmula" value="{{ old('trkhmula') }}"
                                                                placeholder="##/#/####">                                                        
                                                            </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="date_start">Tarikh Tamat</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="date" class="form-control" id="inputDate"
                                                                name="trkhtamat" value="{{ old('trkhtamat') }}"
                                                                placeholder="##/#/####">                                                        
                                                            </div>
                                                    </div>
                                                </div> 
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="status">Status</label>
                                                    <select name="status" class="form-control" id="status">
                                                        <option value="">Select Status</option>
                                                        @foreach (config('optionHandler.status') as $key => $label)
                                                            <option value="{{ $key }}">{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>    
                                                <div class="form-group col-md-6">
                                                    <label for="reportType">Report</label>
                                                    <select name="reportType" class="form-control">
                                                        <option value="">Select Report</option>
                                                        @foreach($repType as $key => $value)
                                                        <option value="{{ $key }}">{{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>                                      
                                            </div>
                                            <hr>
                                            <div class="text-right form-group col-md-12">
                                                <button type="submit" class="btn btn-primary">Generate</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection
