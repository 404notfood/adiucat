@extends('layouts.level', ['level' => $level])

@section('content')
    <h2 class="mb-5 mt-3" style="color:#74c6cf; font-weight:bold;">Bonus</h2>

    <div class="row">
        @foreach ($bonuses as $bonus_group)
            @foreach ($bonus_group as $bonus)
                <div class="col-lg-6 col-xl-4 col-sm-12 mb-3">
                    <div class="p-2">
                        <div class="d-flex align-items-center p-2"
                            style="background: #e6e6ed; border-radius: 5px; min-height: 150px;">
                            <div class="pl-3" style="width: 130px;">
                                <img src="{{ asset('images/' . $bonus['img']) }}"
                                    style="width: {{ $bonus['width'] }};" />
                            </div>
                            <div class="pl-4">
                                {{ $bonus['description'] }} <br />
                                <a href=" {{ $bonus['url'] }}" target="_blank">
                                    {{ $bonus['name'] }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>
@endsection
