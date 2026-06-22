@extends('partials.layout')
@section('title', 'Confirm Password')
@section('content')
    <div class="card w-96 bg-base-100 shadow-xl mx-auto mt-8">
        <div class="card-body">
            <h2 class="card-title">{{ __('Confirm Password') }}</h2>

            <p class="text-sm text-base-content/70">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">@lang('Password')</legend>
                    <input type="password" name="password" class="input w-full"
                        placeholder="@lang('Password')" required autocomplete="current-password" />
                    @error('password')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="flex justify-end mt-4">
                    <button class="btn btn-primary">
                        {{ __('Confirm') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection