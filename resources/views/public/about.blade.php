@extends('layouts.app')

@section('content')
  <div class="mx-auto max-w-4xl mt-10 space-y-6">
    <header>
      <h1 class="text-3xl font-bold text-slate-900">Tentang Kami</h1>
      <p class="text-slate-600 mt-2">
        JeWePe adalah Wedding Organizer yang fokus pada pengalaman klien—mulai dari perencanaan hingga eksekusi di hari-H.
      </p>
    </header>

    <section class="rounded-2xl bg-white border border-slate-200 p-6">
      <h2 class="text-lg font-semibold text-slate-900">Misi</h2>
      <p class="text-slate-700 mt-2">
        Membuat proses persiapan pernikahan lebih mudah, transparan, dan menyenangkan.
      </p>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6">
      <h2 class="text-lg font-semibold text-slate-900">Nilai</h2>
      <ul class="mt-2 space-y-1 text-slate-700 list-disc list-inside">
        <li>Profesional & bertanggung jawab</li>
        <li>Transparan pada biaya & progress</li>
        <li>Solutif, ramah, dan cepat respon</li>
      </ul>
    </section>

    <div>
      <a href="{{ route('packages.index') }}" class="inline-block rounded-xl bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">
        Lihat Paket
      </a>
    </div>
  </div>
@endsection
