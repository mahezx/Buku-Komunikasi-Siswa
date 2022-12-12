@extends('layout.formHeader')
@section('content')
    <nav>
        <div class="logo-name">
            <div class="logo-image">
                <img src="assets/images/logo.png" alt="">
            </div>

            <span class="logo_name">BuKoS</span>
        </div>

        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="/dashboard">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dahsboard</span>
                </a></li>
                <li><a href="/siswa">
                    <i class="uil uil-book-reader"></i>
                    <span class="link-name">Siswa</span>
                </a></li>
                <li><a href="/guru">
                    <i class="uil uil-users-alt"></i>
                    <span class="link-name">Guru</span>
                </a></li>
                <li><a href="/data_pelanggaran">
                    <div class="bulet"></div>
                    <i class="uil uil-user-exclamation" id="nyala"></i>
                    <span class="link-name" id="nyala">Pelanggaran</span>
                </a></li>
                <li><a href="/data_pelanggaran">
                    <i class="uil uil-user-exclamation"></i>
                    <span class="link-name">Pelanggaran</span>
                </a></li>
                <li><a href="/laporan">
                    <i class="uil uil-notes"></i>
                    <span class="link-name">Laporan</span>
                </a></li>
            </ul>
            
            <ul class="logout-mode">
                <li><a href="#">
                    <i class="uil uil-user-circle"></i>
                    <span class="link-name" id="nama_user">Admin</span>
                    <a href="#">
                        <i class="uil uil-signout"></i>
                        <span class="link-name">Logout</span>
                    </a>
                </a></li>

                <li class="mode">
                    <a href="#">
                        <i class="uil uil-moon"></i>
                    <span class="link-name">Dark Mode</span>
                </a>

                <div class="mode-toggle">
                  <span class="switch"></span>
                </div>
            </li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
            <!--<img src="images/profile.jpg" alt="">-->
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-book-reader"></i>
                    <span class="text">Edit Data Pelanggaran</span>
                </div>
                <div class="form-section">
                    <form action="/data_pelanggaran/edit_pelanggaran/update/{{$pelanggaran->id}}" method="post" enctype="multipart/form-data">
                        @method('put')
                        @csrf
                        <div class="inputan">
                            <label>Bentuk Pelanggaran</label>
                            <textarea name="bentuk_pelanggaran" rows="3" class="form-control" placeholder="Bentuk Pelanggaran">{{$pelanggaran->bentuk_pelanggaran}}</textarea>
                        </div>
                        <div class="inputan">
                            <label>Jenis Pelanggaran</label>
                            <select class="form-select" required="require" name="jenis_pelanggaran">
                                <option selected>Pilih jenis pelanggaran</option>
                                <option value="Keterlambatan" @if($pelanggaran -> jenis_pelanggaran == "Keterlambatan") selected @endif>Keterlambatan</option>
                                <option value="Kehadiran" @if($pelanggaran -> jenis_pelanggaran == "Kehadiran") selected @endif >Kehadiran</option>
                                <option value="Pakaian Seragam" @if($pelanggaran -> jenis_pelanggaran == "Pakaian Seragam") selected @endif >Pakaian Seragam</option>
                                <option value="Kepribadian" @if($pelanggaran -> jenis_pelanggaran == "Kepribadian") selected @endif >Kepribadian</option>
                                <option value="Merokok" @if($pelanggaran -> jenis_pelanggaran == "Merokok") selected @endif >Merokok</option>
                                <option value="Pornografi" @if($pelanggaran -> jenis_pelanggaran == "Pornografi") selected @endif >Pornografi</option>
                                <option value="Senjata Tajam" @if($pelanggaran -> jenis_pelanggaran == "Senjata Tajam") selected @endif >Senjata Tajam</option>
                                <option value="Narkoba & Minuman Keras" @if($pelanggaran -> jenis_pelanggaran == "Narkoba & Minuman Keras") selected @endif >Narkoba & Minuman Keras</option>
                                <option value="Berkelahi / Tawuran" @if($pelanggaran -> jenis_pelanggaran == "Berkelahi / Tawuran") selected @endif >Berkelahi / Tawuran</option>
                                <option value="Intimidasi / Ancaman Kekerasan" @if($pelanggaran -> jenis_pelanggaran == "Intimidasi / Ancaman Kekerasan") selected @endif >Intimidasi / Ancaman Kekerasan</option>
                            </select>
                        </div>
                        <div class="inputan">
                            <label>Poin</label>
                            <input type="text" name="poin" required="require" placeholder="Poin" value="{{$pelanggaran->poin}}">
                        </div>
                        <div class="inputan">
                            <label>Sanksi</label>
                            <textarea name="sanksi" rows="3" class="form-control" placeholder="Sanksi">{{$pelanggaran->sanksi}}</textarea>
                        </div>
                        <div class="btn-group2">
                            <a href="/data_pelanggaran"><button type="button" class="btn-cancel">Cancel</button></a>
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <script src="/assets/js/dashboard.js"></script>
@endsection