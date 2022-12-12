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
            <div class="profil">
                <span>Mahesa</span>
                <img src="assets/images/profile-picture/gambar_default/biasa.jpg" alt="Admin">
            </div>
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-notes"></i>
                    <span class="text">Data Laporan</span>
                </div>

                <div class="activity-data">
                    <div class="action-sect">
                        <div class="btn-group">
                            <a href="/laporan/tambah_laporan"><button class="btn-tambah" type="button">Tambah</button></a> 
                            <a href=""><button class="btn-download">Cetak PDF</button></a>
                        </div>
                        <div class="search-box">
                            <i class="uil uil-search"></i>
                            <input type="text" placeholder="Search here...">
                        </div> 
                    </div>
                    <div class="table-activity">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas & Jurusan</th>
                                    <th>Wali Kelas</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th>Poin</th>
                                    <th>Pada</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            
                            @foreach($laporan as $l)
                            <tbody>
                                <tr>
                                    <td>{{$l->id}}</td>
                                    @foreach( $l->siswa as $sis)
                                    <td>{{$sis -> nama_siswa}}</td>
                                    <td>{{$sis -> kelas -> kelas_jurusan}} {{$sis -> jurusan}} </td>
                                    <td>{{$sis-> kelas -> guru -> nama_guru}}</td>
                                    @endforeach
                                    @foreach($l-> pelanggaran as $pel)
                                    <td>{{$pel->jenis_pelanggaran}}</td>
                                    <td>{{$pel->poin}}</td>
                                    @endforeach
                                    <td>{{$l->created_at->format('j F Y')}}</td>
                                    <td>
                                        <div class="table-buttons">
                                            <a href="/laporan/edit_laporan/{{$l->id}}"><button class="btn btn-edit "><i class="fa-sharp fa-solid fa-pen-to-square"></i></button></a> 
                                        </div>  
                                    </td>
                                </tr>
                            </tbody>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="assets/js/dashboard.js"></script>
@endsection