@extends('.layout.dashboardHeader')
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
                    <div class="bulet"></div>
                    <i class="uil uil-book-reader" id="nyala"></i>
                    <span class="link-name" id="nyala">Siswa</span>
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
                    <i class="uil uil-book-reader"></i>
                    <span class="text">Detail Data Siswa</span>
                </div>

                <div class="activity-data">
                    <div class="detail">
                        <div class="profil">
                        <div class="data-class">
                            <label>Nama Siswa </label>
                            <input type="disable" value="{{$siswa -> nama_siswa}}" disabled>
                        </div>
                        <div class="data-class">
                            <label>NISN</label>
                            <input type="disable" value="{{$siswa -> nisn}}" disabled>
                        </div>
                        <div class="data-class">
                            <label>Kelas & Jurusan</label>
                            <input type="disable" value="{{$siswa -> kelas -> kelas_jurusan}}" disabled>
                        </div>
                        <div class="data-class">
                            <label>Wali Kelas</label>
                            <input type="disable" value="{{$siswa -> kelas -> guru -> nama_guru}}" disabled>
                        </div>
                        <div class="data-class">
                            <label>Jenis Kelamin</label>
                            <input type="disable" value="{{$siswa -> jenis_kelamin}}" disabled>
                        </div>
                            <div class="data-class">
                                <label>Bentuk Pelanggaran</label>
                                    <ul style="list-style:number;">
                                        @foreach($siswa-> pelanggaran as $pel)
                                        <li style="font-weight: bold;color:var(--text-color);margin-left:20px;">
                                            {{$pel->bentuk_pelanggaran}}                                    
                                        </li>
                                        @endforeach
                                    </ul> 
                            </div>
                        
                            <div class="data-class">
                                <label>Total Poin</label>
                                    <ul style="margin-left: 20px">
                                        <li style="font-weight: bold;color:var(--text-color);">
                                        @php
                                            $poin = $siswa -> poin;
                                            $total = $poin;  
                                        @endphp
                                        @foreach($siswa -> pelanggaran as $poin)
                                            @php
                                            $total += $poin -> poin
                                            @endphp
                                        @endforeach
                                        {{$total}}  
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="/assets/js/dashboard.js"></script>
@endsection