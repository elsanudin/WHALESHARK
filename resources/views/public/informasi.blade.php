@extends('layouts.app1')

<h2>Informasi Wisata</h2>
    <div class="content-informasi">
        <img class="img-informasi" src="{{ asset('images/wisata.jpeg') }}" alt="">
        <div class="card-descripsi">
            <p class="describsi">Wisata Hiu Paus Botubarani merupakan <br>
                                destinasi wisata bahari unggulan yang <br>
                                menawarkan pengalamen snorkering ber- <br>
                                sama hiu paus jinak di habitat alaminya.</p>
            <div class="info">
                <div class="card-jam">
                    <h5>Jam Buka</h5>
                    <p class="jam">06:00 - 17:00</p>
                </div>
                <div>
                    <h5>Lokasi</h5>
                    <p class="lokasi">Botubarani, Kec. Kabila Bone, Kabupaten Bone Bolango, Gorontalo 96117</p>
                </div>
            </div>
        </div>
        <div class="card-rules"> 
            <h5>Aturan Wisata</h5>
            <li>dilarang memakai cincin dan gelang</li>
            <li>jaga kebersihan lingkungan</li>
            <li>-</li>
            <li>-</li>
        </div>
    </div>