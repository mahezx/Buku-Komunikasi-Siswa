@extends('layout.dashboardHeader')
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
                <li><a href="/kelas_jurusan">
                    <div class="bulet"></div>
                    <i class="fa-solid fa-school-flag" id="nyala"></i>
                    <span class="link-name" id="nyala">Kelas & Jurusan</span>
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
            <div class="profil">
                <span>Mahesa</span>
                <img src="assets/images/profile-picture/gambar_default/biasa.jpg" alt="Admin">
            </div>
        </div>
            
            <!--<img src="images/profile.jpg" alt="">-->
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-users-alt"></i>
                    <span class="text">Data Kelas & Jurusan</span>
                </div>
                    <div class="form-section">
                        <form action="/kelas_jurusan/tambah_kelas/store" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="inputan">
                                <label>Nama Kelas & Jurusan</label>
                                <input type="text" name="kelas_jurusan" required="require" placeholder="Nama Kelas & Jurusan">
                            </div>
                            <div class="inputan">
                                <label>Wali Kelas</label>
                                <select class="select-option" required="require" name="guru_id" id="guru_id">
                                    <option selected>Pilih wali kelas siswa</option>
                                    @foreach ($wali_kelas as $wk)
                                    <option value="{{$wk->id}}">{{$wk->nama_guru}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="btn-group2">
                                <a href="/kelas_jurusan"><button type="button" class="btn-cancel">Cancel</button></a>
                                <button type="submit" class="btn-submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    <script src="/assets/js/dashboard.js"></script>
@endsection