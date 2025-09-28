@extends('layouts.app')

@section('content')
{{-- ========= HERO (gradasi ungu + overlay image) ========= --}}
<section
  class="relative mx-auto max-w-7xl mt-6 rounded-[28px] overflow-hidden isolate"
  style="background-image:url('{{ asset('images/hero.jpg') }}'); background-size:cover; background-position:center;"
  aria-label="Hero"
>
  {{-- overlay gradasi ungu agar nuansa sesuai palet --}}
  <div class="absolute inset-0" style="
      background:
        linear-gradient(180deg, #5F3766EE 0%, #7D5585E6 40%, #9C72A4CC 70%, #D9C0C580 100%);
      mix-blend:multiply;"></div>
  {{-- lapisan tipis supaya teks tetap kontras --}}
  <div class="absolute inset-0 bg-white/20"></div>

  <div class="relative px-6 sm:px-10 py-14 sm:py-20 text-white">
    <div class="max-w-3xl">
      <p class="text-sm tracking-wide opacity-90">
        {{ optional($setting)->tagline ?: 'Wedding Organizer • Elegant • Friendly Budget' }}
      </p>
      <h1 class="mt-2 text-3xl sm:text-5xl font-extrabold leading-tight">
        Bebas Pusing Urus <span class="opacity-90">Pernikahan</span><br class="hidden sm:block">
        Nikmati Momen Besarnya 💍
      </h1>
      <p class="mt-4 text-base sm:text-lg opacity-90">
        Paket fleksibel, vendor tepercaya, dan panduan yang jelas—semuanya kami sederhanakan
        agar kamu fokus ke kebahagiaan di hari H.
      </p>

      <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('packages.index') }}"
           class="inline-flex items-center rounded-xl px-5 py-2.5 text-white hover:opacity-90"
           style="background:#B88A75">
          Lihat Paket
        </a>
        <a href="{{ route('contact.form') }}"
           class="inline-flex items-center rounded-xl px-5 py-2.5 border hover:bg-white/10"
           style="border-color:#D9C0C5">
          Konsultasi Gratis
        </a>
      </div>
    </div>

    {{-- Short features --}}
    <div class="mt-10 grid sm:grid-cols-3 gap-5">
      <article class="rounded-2xl p-5 border/0.5 shadow-sm"
               style="background:#FFFFFFE6;border:1px solid #EDE7EE;">
        <div class="text-sm font-semibold" style="color:#5F3766">Wedding Planners</div>
        <p class="text-sm mt-1" style="color:#5F3766CC">
          Checklist & timeline jelas dari lamaran sampai resepsi—anti bingung.
        </p>
      </article>

      <article class="rounded-2xl p-5 border/0.5 shadow-sm"
               style="background:#FFFFFFE6;border:1px solid #EDE7EE;">
        <div class="text-sm font-semibold" style="color:#5F3766">Invitation Templates</div>
        <p class="text-sm mt-1" style="color:#5F3766CC">
          Template undangan elegan, tinggal ubah warna & teks, langsung jadi.
        </p>
      </article>

      <article class="rounded-2xl p-5 border/0.5 shadow-sm"
               style="background:#FFFFFFE6;border:1px solid #EDE7EE;">
        <div class="text-sm font-semibold" style="color:#5F3766">More Than You Think…</div>
        <p class="text-sm mt-1" style="color:#5F3766CC">
          Ide dekor, vendor, dan paket hemat tanpa mengorbankan kualitas.
        </p>
        <div class="mt-3 rounded-xl overflow-hidden" style="border:1px solid #EDE7EE">
          <img src="{{ asset('images/table.jpg') }}" alt="Inspiration table"
               class="w-full h-32 object-cover">
        </div>
      </article>
    </div>
  </div>
</section>

{{-- ========= WHY US / ABOUT ========= --}}
<section id="about" class="mx-auto max-w-7xl mt-10 px-6 sm:px-10">
  <div class="rounded-[28px] p-6 sm:p-10"
       style="background:#FFFFFF;border:1px solid #E7DADF">
    <h2 class="text-2xl sm:text-3xl font-bold" style="color:#5F3766">Kenapa pilih kami?</h2>
    <p class="mt-2" style="color:#5F3766CC">Tiga alasan yang paling sering bikin klien kami tenang.</p>

    <dl class="mt-6 grid sm:grid-cols-3 gap-4 text-sm">
      <div class="rounded-xl p-4" style="border:1px solid #E7DADF">
        <dt class="font-semibold" style="color:#5F3766">Tim berpengalaman</dt>
        <dd class="mt-1" style="color:#5F3766CC">Ratusan event, SOP rapi, dan vendor kurasi.</dd>
      </div>
      <div class="rounded-xl p-4" style="border:1px solid #E7DADF">
        <dt class="font-semibold" style="color:#5F3766">Transparan & fleksibel</dt>
        <dd class="mt-1" style="color:#5F3766CC">Semua biaya jelas, paket bisa disesuaikan kebutuhanmu.</dd>
      </div>
      <div class="rounded-xl p-4" style="border:1px solid #E7DADF">
        <dt class="font-semibold" style="color:#5F3766">Support cepat</dt>
        <dd class="mt-1" style="color:#5F3766CC">Respons WhatsApp & email yang responsif selama proses.</dd>
      </div>
    </dl>
  </div>
</section>

{{-- ========= PACKAGE PREVIEW ========= --}}
<section class="mx-auto max-w-7xl mt-10 px-6 sm:px-10">
  <div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold" style="color:#5F3766">Paket Populer</h2>
    <a href="{{ route('packages.index') }}" class="text-sm underline" style="color:#7D5585">
      Lihat semua →
    </a>
  </div>

  <div class="mt-4 grid sm:grid-cols-3 gap-5">
    @forelse(($items ?? collect())->take(3) as $pkg)
      <article class="rounded-2xl p-5 hover:shadow-sm transition"
               style="background:#FFFFFF;border:1px solid #E7DADF">
        <h3 class="font-semibold truncate" style="color:#5F3766">{{ $pkg->name }}</h3>
        <div class="mt-1" style="color:#7D5585">Rp {{ number_format((int)$pkg->price,0,',','.') }}</div>
        @if($pkg->description)
          <p class="mt-2 text-sm" style="color:#5F3766CC">{{ $pkg->description }}</p>
        @endif
        <a href="{{ route('package.show', $pkg->slug) }}"
           class="mt-4 inline-block rounded-lg px-4 py-2 text-white hover:opacity-90"
           style="background:#B88A75">Lihat Detail</a>
      </article>
    @empty
      <div class="sm:col-span-3">
        <div class="rounded-xl p-6" style="border:1px solid #E7DADF;background:#FFFFFF;color:#5F3766CC">
          Belum ada paket aktif. Silakan kembali lagi nanti ya.
        </div>
      </div>
    @endforelse
  </div>
</section>

{{-- ========= BIG CTA (gradien ungu lembut) ========= --}}
<section class="mx-auto max-w-7xl mt-10 px-6 sm:px-10">
  <div class="rounded-[28px] p-8 sm:p-10"
       style="background:linear-gradient(135deg,#9C72A41A 0%,#D9C0C533 100%);border:1px solid #E7DADF;">
    <div class="sm:flex items-center justify-between gap-6">
      <div class="max-w-2xl">
        <h2 class="text-2xl sm:text-3xl font-bold" style="color:#5F3766">Siap diskusi konsep & budget?</h2>
        <p class="mt-2" style="color:#5F3766CC">
          Ceritakan kebutuhanmu, kami bantu rekomendasikan paket terbaik—gratis.
        </p>
      </div>
      <div class="flex gap-3 mt-4 sm:mt-0">
        <a href="{{ route('contact.form') }}"
           class="rounded-xl px-5 py-2.5 text-white hover:opacity-90"
           style="background:#B88A75">Hubungi Kami</a>
        <a href="{{ route('about') }}"
           class="rounded-xl px-5 py-2.5"
           style="background:#FFFFFF;border:1px solid #E7DADF;color:#5F3766">Tentang Kami</a>
      </div>
    </div>
  </div>
</section>

{{-- ========= CONTACT STRIP ========= --}}
<section id="contact" class="mx-auto max-w-7xl mt-10 px-6 sm:px-10 mb-10">
  <div class="rounded-2xl p-5 text-sm"
       style="background:#FFFFFF;border:1px solid #E7DADF;color:#5F3766">
    Kontak cepat:
    <span class="ml-1">{{ optional($setting)->contact_email ?: 'halo@example.com' }}</span>
    <span class="mx-2">•</span>
    <span>{{ optional($setting)->contact_phone ?: '0812-0000-0000' }}</span>
  </div>
</section>
@endsection
