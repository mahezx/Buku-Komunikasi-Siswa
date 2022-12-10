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
                    <span class="text">Tambah Data Siswa</span>
                </div>
                <div class="form-section">
                    <form action="/siswa/edit_siswa/update/{{$siswa->id}}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                        <div class="inputan">
                            <label>Nama Siswa</label>
                            <input type="text" name="nama_siswa" required="require" placeholder="Nama Siswa" value="{{$siswa->nama_siswa}}">
                        </div>
                        <div class="inputan">
                            <label>Gambar Siswa</label>
                            <input type="file" name="gambar" class="inputan-file" accept="image/png, image/jpg, image/gif, image/jpeg">
                        </div>
                        <div class="inputan">
                            <label>NISN</label>
                            <input type="number" name="nisn" required="require" placeholder="NISN" value="{{$siswa->nisn}}">
                        </div>
                        <div class="inputan">
                            <label>Nomor Handphone</label>
                            <input type="number" name="no_telp" required="require" placeholder="Nomor Handphone" value="{{$siswa->no_telp}}">
                        </div>
                        <div class="inputan">
                            <label>Email</label>
                            <input type="email" name="email" required="require" placeholder="Email" value="{{$siswa->email}}">
                        </div>
                        <div class="inputan">
                            <label>Password</label>
                            <input type="password" name="password" required="require" placeholder="Password" value="{{$siswa->password}}">
                        </div>
                        <div class="inputan">
                            <label>Jenis Kelamin</label>
                            <select class="select-option" required="require" name="jenis_kelamin">
                                <option selected>Pilih jenis kelamin siswa</option>
                                <option value="Laki-laki"@if($siswa -> jenis_kelamin == "Laki-laki") selected @endif>Laki-laki</option>
                                <option value="Perempuan"@if($siswa -> jenis_kelamin == "Perempuan") selected @endif>Perempuan</option>
                            </select>
                        </div>
                        <div class="inputan">
                            <label>Kelas</label>
                            <select class="select-option" required="require" name="kelas">
                                <option selected>Pilih kelas siswa</option>
                                <option value="X"@if($siswa -> kelas == "X") selected @endif>X</option>
                                <option value="XI"@if($siswa -> kelas == "XI") selected @endif>XI</option>
                                <option value="XII"@if($siswa -> kelas == "XII") selected @endif>XII</option>
                            </select>
                        </div>
                        <div class="inputan">
                            <label>Jurusan</label>
                            <select class="form-select" required="require" name="jurusan">
                                <option selected>Pilih jurusan siswa</option>
                                <option value="PPLG" @if($siswa -> jurusan == "PPLG") selected @endif>Pengembangan Perangkat Lunak & Game</option>
                                <option value="Animasi" @if($siswa -> jurusan == "Animasi") selected @endif>Animasi</option>
                                <option value="TKJ" @if($siswa -> jurusan == "TKJ") selected @endif>Teknik Komputer & Jaringan</option>
                                <option value="BRF"  @if($siswa -> jurusan == "BRF") selected @endif>Broadcasting & Film</option>
                                <option value="TEI" @if($siswa -> jurusan == "TEI") selected @endif>Teknik Elektronika & Industri</option>
                            </select>
                        </div>
                        <div class="inputan">
                            <label>Alamat</label>
                            <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat">{{$siswa->alamat}}</textarea>
                        </div>
                        <div class="btn-group2">
                            <a href="/siswa"><button type="button" class="btn-cancel">Cancel</button></a>
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <script src="/assets/js/dashboard.js"></script>
@endsection