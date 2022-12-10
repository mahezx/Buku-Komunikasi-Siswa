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
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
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
                    <span class="text">Data Siswa</span>
                </div>

                <div class="activity-data">
                <div class="action-sect">
                    <div class="btn-group">
                    <a href="/siswa/tambah_siswa"><button class="btn-tambah" type="button"><i class="fa-regular fa-plus"></i> Tambah Siswa</button></a> 
                        <a href=""><button class="btn-download">Download PDF</button></a>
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
                                <th>Gambar</th>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th>Kelas & Jurusan</th>
                                <th>Jenis Kelamin</th>
                                <th>Wali Kelas</th>
                                <th>Poin</th>
                                <th>Action</th>
                            </thead>
                            @foreach($siswa as $s)
                            <tbody>
                                <td>{{$s->id}}</td>
                                <td>
                                    @if($s->gambar)
                                        <img class="pfp-table" src="{{ asset('assets/images/profile-picture/gambar_siswa/'.$s->gambar) }}">
                                    @else($s -> gambar = null)
                                        <img class="pfp-table" src="assets/images/profile-picture/gambar_default/biasa.jpg" alt="1">
                                    @endif
                                </td>
                                <td>{{$s->nama_siswa}}</td>
                                <td>{{$s->nisn}}</td>
                                <td>{{$s->kelas}} {{$s->jurusan}}</td>
                                <td>{{$s->jenis_kelamin}}</td>
                                <td>{{$s-> guru -> nama_guru ?? 'Belum Terrelasi'}}</td>
                                <td>
                                    @php
                                      $total = 0;  
                                    @endphp
                                    @foreach($s -> pelanggaran as $poin)
                                        {{$poin->poin}}
                                        @php
                                        $total += $poin -> poin
                                        @endphp
                                    @endforeach
                                    <p>{{$total}}</p>
                                </td>
                                <td>
                                    <a href="{{ asset('gambar_siswa/'. $s->gambar ) }}" target="_blank" rel="noopener noreferrer"><button class="btn btn-info me-2"><i class="fa-sharp fa-solid fa-circle-info"></i></button></a>    
                                    <a href="/siswa/edit_siswa/{{$s->id}}"><button class="btn btn-primary me-2"><i class="fa-sharp fa-solid fa-pen-to-square"></i></button></a> 
                                    <a href="/siswa/delete/{{$s->id}}"><button type="submit" class="btn btn-danger"><i class="fa-sharp fa-solid fa-trash"></i></button></a>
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