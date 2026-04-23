@extends('layouts.app1')
<div class="container">

  <!-- Event & Pengumuman -->
  <div class="card">
    <div class="card-header">
        <h2>📢 Event & Pengumuman</h2>
        <a href="#">Lihat Semua ></a>
    </div>

    @foreach($events as $event)
    <div class="event-item">
        <img src="{{ asset('images/' . $event->gambar) }}" alt="">
        <div class="event-content">
            <h4>{{ $event->judul }}</h4>
            <p>{{ $event->deskripsi }}</p>
            <span>📅 {{ $event->tanggal_mulai }} - {{ $event->tanggal_selesai }}</span>
        </div>
    </div>
    @endforeach

</div>

  <!-- Peta Lokasi -->
  <div class="card">
    <div class="card-header">
    <h2> Lokasi</h2>
    </div>

    <div class="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d475.3202910278997!2d123.10024805876915!3d0.47444977962064777!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x327f2ade3278e40f%3A0x96bf2e81f3f8083c!2sWhale%20Shark%20Gorontalo!5e0!3m2!1sid!2sus!4v1776737959519!5m2!1sid!2sus" 
            width="100%" 
            height="240" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">

        </iframe>
    </div>
  </div>

</div>
