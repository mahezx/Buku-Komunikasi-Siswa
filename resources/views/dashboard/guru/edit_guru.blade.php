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
                    <i class="uil uil-book-reader"></i>
                    <span class="text">Edit Data Guru</span>
                </div>
                <div class="form-section">
                    <form action="/guru/edit_guru/update/{{$guru->id}}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div class="inputan">
                            <label>Nama Guru</label>
                            <input type="text" name="nama_guru" required="require" placeholder="Nama Guru" value="{{$guru->nama_guru}}">
                        </div>
                        <div class="inputan">
                            <label>Gambar Guru</label>
                            <input type="file" name="gambar" class="inputan-file" accept="image/png, image/jpg, image/gif, image/jpeg">
                        </div>
                        <div class="inputan">
                            <label>NIP</label>
                            <input type="number" name="nip" required="require" placeholder="NIP Guru" value="{{$guru->nip}}">
                        </div>
                        <div class="inputan">
                            <label>Mata Pelajaran</label>
                            <input type="text" name="mata_pelajaran" required="require" placeholder="Mata Pelajaran" value="{{$guru->mata_pelajaran}}">
                        </div>
                        <div class="inputan">
                            <label>Jenis Kelamin</label>
                            <select class="select-option" required="require" name="jenis_kelamin">
                                <option selected>Pilih jenis kelamin guru</option>
                                <option value="Laki-laki"@if($guru -> jenis_kelamin == "Laki-laki") selected @endif>Laki-laki</option>
                                <option value="Perempuan"@if($guru -> jenis_kelamin == "Perempuan") selected @endif>Perempuan</option>
                            </select>
                        </div> 
                        <div class="inputan">
                            <label>Alamat</label>
                            <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat">{{$guru->alamat}}</textarea>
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