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
                <li><a href="/kelas_jurusan">
                    <i class="fa-solid fa-school-flag"></i>
                    <span class="link-name">Kelas & Jurusan</span>
                </a></li>
                <li><a href="/data_pelanggaran">
                    <i class="uil uil-user-exclamation"></i>
                    <span class="link-name">Pelanggaran</span>
                </a></li>
                <li><a href="/laporan">
                    <div class="bulet"></div>
                    <i class="uil uil-notes" id="nyala"></i>
                    <span class="link-name" id="nyala">Laporan</span>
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
                    <span class="text">Edit Data Laporan</span>
                </div>
                <div class="form-section">
                    <form action="/laporan/edit_laporan/update/{{$laporan->id}}" method="post" enctype="multipart/form-data">
                        @method('put')
                        @csrf
                        <div class="inputan">
                            <label>Nama Siswa</label>
                            <select class="select-option" required="require" name="siswa_id" id="siswa_id" >
                                <option selected value="$laporan -> siswa_id">{{$laporan-> kelas -> guru -> nama_guru  ?? 'ga bisa a'}}</option>
                                @foreach ($nmsiswa as $ns)
                                    <option value="{{$ns->id}}">{{$ns -> nama_siswa}}</option>
                                @endforeach
                            </select>   
                        </div>
                        <div class="inputan">
                            <label>Bentuk Pelanggaran</label>
                            <select class="form-select" required="require" name="pelanggaran_id">
                                <option selected value="$laporan -> siswa_id">{{$laporan -> jenis_pelanggaran  ?? 'ga bisa a'}}</option>
                                @foreach ($btkpelanggaran as $bp)
                                <option value="{{$bp->id}}">{{$bp->jenis_pelanggaran}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="btn-group2">
                            <a href="/laporan"><button type="button" class="btn-cancel">Cancel</button></a>
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <script src="/assets/js/dashboard.js"></script>
@endsection