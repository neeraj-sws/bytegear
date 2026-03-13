<footer class="page-footer">
    @php
        use Carbon\Carbon;
        $siteSetting =  siteSettingData();
    @endphp
    @if ($siteSetting->about_us_footer)
        {{$siteSetting->about_us_footer}}
    @else
    <p class="mb-0">Copyright © {{ Carbon::now()->format('Y') }}. All right reserved.</p>
    @endif
</footer>

