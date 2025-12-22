 <section class="content-header">
      <h1>
        Dashboard 
      </h1>
    </section>

<section class="content-header">
<center>
<h2><strong>SISTEM INFORMASI PERPUSTAKAAN</strong></h2>
<p><h3><strong>SMP AT TIN UNIVERSITAS MUHAMMADIYAH PURWOKERTO</strong></h3></p>
<p class="lead">Dengan adanya sistem ini diharapkan dapat membantu petugas dalam melayani peminjaman dan pengembalian buku dengan lebih efisien.</p>
</center>

        <div class="container-fluid">
            <div class="block-header">
                <h></h>
            </div>
			<br>
	
         <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
	  
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>  <?php
                            $koneksi = new mysqli("localhost","root","","db_perpustakaan1");
                            $data = mysqli_query($koneksi,"SELECT  COUNT(a.id) as judul FROM tb_buku a ");
                                if (mysqli_num_rows($data) > 0) {
                                    while($dat = mysqli_fetch_array($data)){
                                ?>
                                <div class="stat-digit"><span class="count"><?php echo $dat['judul'];?></span></div>
                                 <?php
                                        }
                                         }else {
                                            echo "0 results";
                                        }

                                        mysqli_close($koneksi);
                                ?>
			  </h3>

              <p><strong>DATA BUKU</strong></p>
			
            </div>
            <div class="icon">
              <i class="ion ion-document"></i>
            </div>
            <a href="?page=buku" class="small-box-footer">Lihat detail <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3>
			  
			  <?php
                            $koneksi = new mysqli("localhost","root","","db_perpustakaan1");
                            $data = mysqli_query($koneksi,"SELECT  COUNT(a.nis) as nama FROM tb_anggota a ");
                                if (mysqli_num_rows($data) > 0) {
                                    while($dat = mysqli_fetch_array($data)){
                                ?>
                                <div class="stat-digit"><span class="count"><?php echo $dat['nama'];?></span></div>
                                 <?php
                                        }
                                         }else {
                                            echo "0 results";
                                        }

                                        mysqli_close($koneksi);
                                ?>
			  
			  </h3>

              <p><strong>DATA ANGGOTA</strong></p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="?page=anggota" class="small-box-footer">Lihat detail <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3>
			  
			  <?php
                            $koneksi = new mysqli("localhost","root","","db_perpustakaan1");
                            $data = mysqli_query($koneksi,"SELECT  COUNT(a.id) as judul FROM tb_transaksi a where status='Pinjam' ");
                                if (mysqli_num_rows($data) > 0) {
                                    while($dat = mysqli_fetch_array($data)){
                                ?>
                                <div class="stat-digit"><span class="count"><?php echo $dat['judul'];?></span></div>
                                 <?php
                                        }
                                         }else {
                                            echo "0 results";
                                        }

                                        mysqli_close($koneksi);
                                ?>
			  
			  </h3>

              <p><strong>TRANSAKSI</strong></p>
            </div>
            <div class="icon">
              <i class="ion ion-folder"></i>
            </div>
            <a href="?page=transaksi" class="small-box-footer">Lihat detail <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
		
		 

      
      <!-- /.row -->
	  
	  
      <!-- Main row -->

      <!-- /.row (main row) -->
	  
	  
	  

    </section>
    <!-- /.content -->
  