@extends('layouts.home')
@section('title', __('superadmin::lang.pricing'))

@section('content')
<style>
    .cd-price {
        padding: 64px 0 80px;
    }
    .cd-price-hero {
        text-align: center;
        margin-bottom: 42px;
    }
    .cd-price-hero .cd-eyebrow {
        display: inline-block;
        padding: 7px 15px;
        border-radius: 999px;
        border: 1px solid var(--cd-line);
        background: rgba(255, 255, 255, .04);
        color: var(--cd-muted);
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: .6px;
        text-transform: uppercase;
    }
    .cd-price-hero h1 {
        margin: 18px 0 0;
        font-size: clamp(32px, 5vw, 52px);
        font-weight: 800;
        letter-spacing: -.03em;
        color: #fff;
        background: linear-gradient(180deg, #ffffff 34%, #a9c6f5 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .cd-price-hero p {
        margin: 14px auto 0;
        max-width: 560px;
        color: var(--cd-muted);
        font-size: 16.5px;
        line-height: 1.65;
    }
    .cd-price-lang {
        margin-top: 18px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--cd-muted);
        font-size: 13px;
    }
    .cd-price-lang select {
        background: rgba(255,255,255,.06);
        color: #fff;
        border: 1px solid var(--cd-line);
        border-radius: 10px;
        padding: 8px 12px;
        min-width: 180px;
    }
    .cd-footer {
        border-top: 1px solid var(--cd-line);
        padding: 26px 0;
        color: #7d8db0;
        font-size: 13.5px;
        text-align: center;
    }
    @media (max-width: 720px) {
        .cd-price { padding-top: 36px; }
    }
</style>

<main>
    <section class="cd-price">
        <div class="cd-container">
            <div class="cd-price-hero">
                <span class="cd-eyebrow">@lang('superadmin::lang.pricing')</span>
                <h1>@lang('superadmin::lang.packages')</h1>
                <p>@lang('superadmin::lang.pricing_subtitle')</p>
                <div class="cd-price-lang">
                    <select id="change_lang" aria-label="@lang('superadmin::lang.pricing')">
                        @foreach(config('constants.langs') as $key => $val)
                            <option value="{{$key}}"
                                @if( (empty(request()->lang) && config('app.locale') == $key) || request()->lang == $key)
                                    selected
                                @endif
                            >{{$val['full_name']}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @include('superadmin::pricing.partials.plans')
        </div>
    </section>

    <footer class="cd-footer">
        <div class="cd-container">
            &copy; {{ date('Y') }} {{ config('app.name', 'ultimatePOS') }}
        </div>
    </footer>
</main>
@endsection

@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#change_lang').change( function(){
            window.location = "{{ route('pricing') }}?lang=" + $(this).val();
        });
    })
</script>
@endsection
