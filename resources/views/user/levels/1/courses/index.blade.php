@extends('layouts.level',array('level' => 1))

@section('content')
<style>
    .level-div{
        border-radius: 5px;
        border: 1px solid #CCC !important;
        margin: 8px;
        text-align: center;
        padding: 24px 36px;
        font-size: 2rem;
    }

</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <a role="button" href="/home" class="float-left btn btn-light"><i class="fas fa-home fa-lg"></i></a>
                    <span style="vertical-align: middle; line-height:35px;">{{ __('Cours') }}</span>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="row justify-content-center">
                        <a role="button" href="/l/1/c/1" class="level-div btn btn-light">1</a>
                        <a role="button" href="/l/1/c/2" class="level-div btn btn-light" disabled>2</a>
                        <a role="button" href="/l/1/c/3" class="level-div btn btn-light" disabled>3</a>
                        <a role="button" href="/l/1/c/4" class="level-div btn btn-light" disabled>4</a>
                        <a role="button" href="/l/1/c/5" class="level-div btn btn-light" disabled>5</a>
                        <a role="button" href="/l/1/c/6" class="level-div btn btn-light" disabled>6</a>
                        <a role="button" href="/l/1/c/7" class="level-div btn btn-light" disabled>7</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
