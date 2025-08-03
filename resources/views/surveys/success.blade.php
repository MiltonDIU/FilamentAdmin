@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-white bg-success">
                        <h4>Success!</h4>
                    </div>

                    <div class="card-body">
                        <div class="alert alert-success" role="alert">
                            <h5 class="alert-heading">Your submission was successful!</h5>
                            <p>Thank you for providing the concern details. We have received your information and will process it shortly.</p>
                            <hr>
                            <p class="mb-0">If you need further assistance, feel free to contact us at any time.</p>
                        </div>

                        <a href="{{ url('/') }}" class="btn btn-primary">Go to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
