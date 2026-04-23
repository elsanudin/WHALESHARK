@extends('layouts.app1')
<div class="stats-card">
  <div class="stats-header">
    <h2>📊 Statistik Hari Ini</h2>
  </div>

  <div class="stats-container">

    <div class="stat-box">
      <div class="icon">👥</div>
      <div>
        <h4>1,248</h4>
        <p>Pengunjung</p>
      </div>
    </div>

    <div class="stat-box">
      <div class="icon">⛴️</div>
      <div>
        <h4>48</h4>
        <p>Kapal Beroperasi</p>
      </div>
    </div>

    <div class="stat-box">
      <div class="icon">🏠</div>
      <div>
        <h4>32</h4>
        <p>Homestay Tersedia</p>
      </div>
    </div>

    <div class="stat-box">
      <div class="icon">☀️</div>
      <div>
        <div id="cuaca"></div>

        <script>
        const apiKey = "b4287e38ecb4bb9c43fed587a9c8f7e3";

        fetch(`https://api.openweathermap.org/data/2.5/weather?q=Gorontalo&appid=${apiKey}&units=metric`)
        .then(res => res.json())
        .then(data => {
            let kondisi = "";

            if(data.weather[0].description === 'few clouds') {
                kondisi = "☁️ sedikit berawan";
            }else if(data.weather[0].description === 'broken clouds') {
                kondisi = "☁️☁️ sangat berawan";
            }else if(data.weather[0].description === 'sunny') {
                kondisi = "☀️ cerah";
            }
            document.getElementById("cuaca").innerHTML = `
            🌡️ ${data.main.temp}°C <br>
            ${kondisi}
            `;
        });
        </script>
      </div>
    </div>
    <div class="tracking">
        <iframe 
            src="https://my.wildlifecomputers.com/data/map/?id=65c32169fa64920e1a0da8f5" 
            width="45%" 
            height="240" 
            style="border: none;">
        </iframe>
        <div class="kalender" >
            <h2 style="text-align:center;">📅 Kalender Kemunculan Hiu</h2>

            <div class="calendar" style="display:flex; flex-wrap:wrap;">

                @for ($i = 1; $i <= 31; $i++)
                    @php
                        $tanggal = date('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
                        $jumlah = $data[$tanggal] ?? 0;
                    @endphp

                    <div class="day">
                        <span class="date">{{ $i }}</span>

                        @if($jumlah > 0)
                            <div class="badge">{{ $jumlah }} 🦈</div>
                        @endif
                    </div>
                @endfor

            </div>
        </div>
    </div>
  </div>
</div>