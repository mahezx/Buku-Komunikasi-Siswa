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
                    <div class="bulet"></div>
                    <i class="uil uil-estate" id="nyala"></i>
                    <span class="link-name" id="nyala">Dahsboard</span>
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
                    <i class="uil uil-tachometer-fast-alt"></i>
                    <span class="text">Dashboard</span>
                </div>

                <div class="boxes">
                    <div class="box box1">
                        <i class="uil uil-users-alt"></i>
                        <span class="text">Jumlah Siswa</span>
                        <span class="number">{{$hitungsiswa}}</span>
                    </div>
                    <div class="box box2">
                        <i class="uil uil-comments"></i>
                        <span class="text">Jumlah Guru</span>
                        <span class="number">{{$hitungguru}}</span>
                    </div>
                    <div class="box box3">
                        <i class="uil uil-exclamation-circle"></i>
                        <span class="text">Jumlah Pelanggaran</span>
                        <span class="number">{{$hitungpel}}</span>
                    </div>
                </div>
            </div>

            <div class="activity">
                <div class="title">
                    <i class="uil uil-clock-three"></i>
                    <span class="text">Recent Activity</span>
                </div>

                <div class="activity-data">
                    <div class="table-activity">
                        <table>
                            <thead>
                                <th>#</th>
                                <th>Nama Siswa</th>
                                <th>Kelas & Jurusan</th>
                                <th>Wali Kelas</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Poin</th>
                                <th>Pada</th>
                                <th>Action</th>
                            </thead>
                            @foreach($dashboard as $d)
                            <tbody>
                                <tr>
                                    <td>{{$d->id}}</td>
                                    @foreach( $d->siswa as $sis)
                                    <td>{{$sis -> nama_siswa}}</td>
                                    <td>{{$sis -> kelas -> kelas_jurusan}} {{$sis -> jurusan}} </td>
                                    <td>{{$sis-> kelas -> guru -> nama_guru}}</td>
                                    @endforeach
                                    @foreach($d-> pelanggaran as $pel)
                                    <td>{{$pel->jenis_pelanggaran}}</td>
                                    <td>{{$pel->poin}}</td>
                                    @endforeach
                                    <td>{{$d->created_at->format('j F Y')}}</td>
                                    <td>
                                        <div class="table-buttons">
                                            <a href="" target="_blank" rel="noopener noreferrer"><button class="btn btn-info "><i class="fa-sharp fa-solid fa-circle-info"></i></button></a>    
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