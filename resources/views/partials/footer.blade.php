<footer class="mt-10 text-sm text-slate-600">
  <div>Kontak: {{ data_get($setting->contact_json,'email') ?? '-' }} •
      {{ data_get($setting->contact_json,'phone') ?? '-' }}</div>
  <div class="opacity-70">© {{ now()->year }} {{ $setting->org_name ?? 'JeWePe' }}</div>
</footer>
