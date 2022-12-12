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
                    <div class="bulet"></div>
                    <i class="uil uil-users-alt" id="nyala"></i>
                    <span class="link-name" id="nyala">Guru</span>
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
                    <i class="uil uil-users-alt"></i>
                    <span class="text">Data Guru</span>
                </div>

                <div class="activity-data">
                    <div class="action-sect">
                        <div class="btn-group">
                        <a href="/guru/tambah_guru"><button class="btn-tambah" type="button">Tambah</button></a> 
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
                                <th>#</th>
                                <th>Gambar Guru</th>
                                <th>Nama Guru</th>
                                <th>NIP</th>
                                <th>Mata Pelajaran</th>
                                <th>Action</th>
                            </thead>
                            @foreach($guru as $g)
                            <tbody>
                                <td>{{$g->id}}</td>
                                <td>
                                    @if($g->gambar)
                                        <img class="pfp-table" src="{{ asset('assets/images/profile-picture/gambar_guru/'.$g->gambar) }}">
                                    @else($g -> gambar = null)
                                        <img class="pfp-table" src="assets/images/profile-picture/gambar_default/biasa.jpg" alt="1" >
                                    @endif
                                </td>
                                <td>{{$g->nama_guru}}</td>
                                <td>{{$g->nip}}</td>
                                <td>{{$g->mata_pelajaran}}</td>
                                <td>
                                    <div class="table-buttons">
                                        <a href="{{ asset('gambar_guru/'. $g->gambar ) }}" target="_blank" rel="noopener noreferrer"><button class="btn btn-info"><i class="fa-sharp fa-solid fa-circle-info"></i></button></a>    
                                        <a href="/guru/edit_guru/{{$g->id}}"><button class="btn btn-edit"><i class="fa-sharp fa-solid fa-pen-to-square"></i></button></a> 
                                        <a href="/guru/delete/{{$g->id}}"><button type="submit" class="btn btn-hapus"><i class="fa-sharp fa-solid fa-trash"></i></button></a>
                                    </div>
                                </td>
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