@php
    //Planes reutilizables: página de precios y sección "Planes" de la landing
    if (!isset($packages)) {
        $packages = \Modules\Superadmin\Entities\Package::listPackages(true);
    }
    if (!isset($permission_formatted)) {
        $permission_formatted = [];
        foreach (app(\App\Utils\ModuleUtil::class)->getModuleData('superadmin_package') as $permission) {
            foreach ($permission as $details) {
                $permission_formatted[$details['name']] = $details['label'];
            }
        }
    }
    $featured_id = collect($packages)->sortByDesc('price')->pluck('id')->first();
@endphp
<style>
    .cd-price-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 22px;
        align-items: stretch;
    }
    .cd-price-card {
        position: relative;
        display: flex;
        flex-direction: column;
        padding: 28px 24px 24px;
        border-radius: 20px;
        border: 1px solid var(--cd-line);
        background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.02));
        box-shadow: 0 24px 50px -32px rgba(0,0,0,.7);
        min-height: 100%;
    }
    .cd-price-card.is-featured {
        border-color: rgba(56, 189, 248, .45);
        background: linear-gradient(180deg, rgba(21, 114, 232, .22), rgba(255,255,255,.03));
        transform: translateY(-6px);
        box-shadow: 0 30px 60px -28px rgba(21, 114, 232, .75);
    }
    .cd-price-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        padding: 5px 10px;
        border-radius: 999px;
        background: linear-gradient(135deg, #1572E8, #1e3f8f);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    .cd-price-card h3 {
        margin: 0 0 10px;
        font-size: 22px;
        font-weight: 700;
        color: #fff;
    }
    .cd-price-amount {
        margin: 0 0 8px;
        font-family: 'Sora', sans-serif;
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -.03em;
        color: #fff;
        line-height: 1.1;
    }
    .cd-price-amount small {
        display: inline-block;
        margin-left: 4px;
        font-size: 14px;
        font-weight: 600;
        color: var(--cd-muted);
        vertical-align: middle;
    }
    .cd-price-desc {
        margin: 0 0 18px;
        color: var(--cd-muted);
        font-size: 14px;
        line-height: 1.55;
        min-height: 22px;
    }
    .cd-price-features {
        list-style: none;
        margin: 0 0 22px;
        padding: 0;
        display: grid;
        gap: 11px;
        flex: 1;
    }
    .cd-price-features li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: rgba(231, 238, 251, .92);
        font-size: 14.5px;
        line-height: 1.4;
    }
    .cd-price-features i {
        margin-top: 2px;
        color: #38bdf8;
        width: 16px;
        text-align: center;
    }
    .cd-price-card .cd-btn {
        width: 100%;
    }
    .cd-price-card .cd-btn-ghost {
        width: 100%;
    }
    @media (max-width: 720px) {
        .cd-price-card.is-featured { transform: none; }
    }
</style>

@include('superadmin::layouts.partials.currency')
<div class="cd-price-grid">
    @include('superadmin::subscription.partials.packages', [
        'action_type' => 'register',
        'skin' => 'marketing',
        'featured_id' => $featured_id,
    ])
</div>
