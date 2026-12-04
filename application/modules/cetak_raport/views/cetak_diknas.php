
<page backtop="7mm" backbottom="7mm" backleft="10mm" backright="10mm" backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
    <page_footer> 
       <table>
    <tr>
        <td style="width:50px"></td>
        <td style="width:400px"><i><?php echo $det_siswa['nama']; ?></i></td>
        <td style="width:550px"><i><?php echo strtoupper($wali_kelas['nmkelas']); ?></i></td>
        <td style="width:80px"><i>[[page_cu]]</i></td>
    </tr>
    <tr>
        <td style="width:50px;height:20px" colspan="3"></td>
    </tr>
</table>
    </page_footer> 
<style type="text/css">
		body {font-family: arial; font-size: 11pt; width: 8.5in}
		.table {border-collapse: collapse; border: solid 1px #0162b1; width:100%}
		.table tr td, .table tr th {border:  solid 1px #0162b1; padding: 3px;}
		.table tr th {font-weight: bold; text-align: center}
		.rgt {text-align: right;}
		.ctr {text-align: center;}
		.tbl {font-weight: bold}

		table tr td {vertical-align: top}
		.font_kecil {font-size: 12px}
	</style>
<table>
    <tr>
        <td>
            <img src="https://report.mhis.link/images/Logo-MH-Transparan-01.png" width="150" style="margin-left:20px"></td>
        <td>
            <p style="text-align: center; margin-left:100px;"><b>Students' Semester Progress Report of <?php echo $semester; ?> Semester<br><?php echo $ta; ?> School Year<br>
            Mutiara Harapan Islamic Preschool</b></p>
        </td>
    </tr>
</table>
<br><br>
<table>
		<tr>
		    <td style="width:100px">Nama Siswa</td>
			<td>:</td>
			<td style="font-weight: bold; width:150px">
				<?php echo $det_siswa['nama']; ?>
			</td>
			<td>Kelas</td>
			<td>:</td>
			<td style="font-weight: bold; width:130px">
				<?php echo strtoupper($wali_kelas['nmkelas']); ?>
			</td>
		</tr>
		<tr>
		    <td style="width:100px">NIS / NISN</td>
			<td>:</td>
			<td style="font-weight: bold; width:300px">
				<?php echo $det_siswa['nis'] . " / " . $det_siswa['nisn']; ?>
			</td>
			<td>Fase</td>
			<td>:</td>
			<td style="font-weight: bold;">
				Pondasi
			</td>
		</tr>
		<tr>
			<td>Tahun Pelajaran</td>
			<td>:</td>
			<td style="font-weight: bold;">
				<?php echo $ta; ?>
			</td>
			<td style="width:100px">Tinggi Badan</td>
			<td>:</td>
			<td style="font-weight: bold; width:150px">
			<?php echo $nilai_tb['t']; ?> CM
			</td>
		</tr>
		<tr>
			<td>Semester</td>
			<td>:</td>
			<td style="font-weight: bold;">
				<?php echo $semester; ?>
			</td>
			<td style="width:100px">Berat Badan</td>
			<td>:</td>
			<td style="font-weight: bold; width:150px">
			<?php echo $nilai_tb['b']; ?> KG	
			</td>
		</tr>
		<tr>
			<td colspan="6"><br><br></td>
		</tr>
	</table>
<br><br>
<table class="table">
    <tr style="font-weight: bold;text-align: center;">
        <td style="width:90px;padding: 10px 5px;">Aspect of Development</td>
        <td style="padding: 10px 5px;">Progress</td>
    </tr>
    <tr>
        <td style="width:90px;padding: 10px 5px;">Nilai Agama dan Budi Pekerti</td>
        <td style="width:540px;padding: 10px 15px;text-align: justify;"><?php echo $ta_catatan_nna_final; ?></td>
    </tr>
</table>
<page backtop="10mm" backbottom="7mm" backleft="10mm" backright="10mm"
	backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
    <page_footer> 
       <table>
    <tr>
        <td style="width:50px"></td>
        <td style="width:400px"><i><?php echo $det_siswa['nama']; ?></i></td>
        <td style="width:550px"><i><?php echo strtoupper($wali_kelas['nmkelas']); ?></i></td>
        <td style="width:80px"><i>[[page_cu]]</i></td>
    </tr>
    <tr>
        <td style="width:50px;height:20px" colspan="3"></td>
    </tr>
</table>
    </page_footer> 
<table class="table">
    <tr style="font-weight: bold;text-align: center;">
        <td style="width:90px;padding: 10px 5px;">Aspect of Development</td>
        <td style="padding: 10px 5px;">Progress</td>
    </tr>
        <?php
        if (strlen($ta_catatan_fimo_final) > 3500) {
            $breakPoint = strrpos(substr($ta_catatan_fimo_final, 0, 3500), ' ');
            if ($breakPoint === false) {
                $breakPoint = 3500; // If no space found, force split at max length
            }
            $midPart1 = substr($ta_catatan_fimo_final, 0, $breakPoint+1);
            $midPart2 = substr($ta_catatan_fimo_final, $breakPoint + 1);
        ?>
        <tr>
        <td style="width:90px;padding: 10px 5px;">Jati Diri</td>
        <td style="width:540px;padding: 10px 15px;text-align: justify;"><?php echo $ta_catatan_sek_final; ?><br><br>
        <?php echo $midPart1; ?></td>
        </tr>
        <tr>
        <td style="width:90px;padding: 10px 5px;">Jati Diri</td>
        <td style="width:540px;padding: 10px 15px;text-align: justify;">
        <?php echo $midPart2; ?></td>
        </tr>
        <? }else{ ?>
        <tr>
        <td style="width:90px;padding: 10px 5px;">Jati Diri</td>
        <td style="width:540px;padding: 10px 15px;text-align: justify;"><?php echo $ta_catatan_sek_final; ?><br><br>
        <?php echo $ta_catatan_fimo_final; ?></td>
        </tr>
        <? } ?>
        
    
</table>
<page backtop="10mm" backbottom="7mm" backleft="10mm" backright="10mm"
	backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
    <page_footer> 
       <table>
    <tr>
        <td style="width:50px"></td>
        <td style="width:400px"><i><?php echo $det_siswa['nama']; ?></i></td>
        <td style="width:550px"><i><?php echo strtoupper($wali_kelas['nmkelas']); ?></i></td>
        <td style="width:80px"><i>[[page_cu]]</i></td>
    </tr>
    <tr>
        <td style="width:50px;height:20px" colspan="3"></td>
    </tr>
</table>
    </page_footer> 
<table class="table">
    <tr style="font-weight: bold;text-align: center;">
        <td style="width:90px;padding: 10px 5px;">Aspect of Development</td>
        <td style="padding: 10px 5px;">Progress</td>
    </tr>
    <tr>
        <td style="width:90px;padding: 10px 5px;">Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni</td>
        
        <td style="width:540px;padding: 10px 15px;text-align: justify;"><?php echo $ta_catatan_bi_final; ?>
        </td>
    </tr>
</table>
<page backtop="10mm" backbottom="7mm" backleft="10mm" backright="10mm"
	backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
    <page_footer> 
       <table>
    <tr>
        <td style="width:50px"></td>
        <td style="width:400px"><i><?php echo $det_siswa['nama']; ?></i></td>
        <td style="width:550px"><i><?php echo strtoupper($wali_kelas['nmkelas']); ?></i></td>
        <td style="width:80px"><i>[[page_cu]]</i></td>
    </tr>
    <tr>
        <td style="width:50px;height:20px" colspan="3"></td>
    </tr>
</table>
    </page_footer> 
<table class="table">
    <tr style="font-weight: bold;text-align: center;">
        <td style="width:90px;padding: 10px 5px;">Aspect of Development</td>
        <td style="padding: 10px 5px;">Progress</td>
    </tr>
    <tr>
        <td style="width:90px;padding: 10px 5px;">Projek Penguatan Profil Pelajar Pancasila</td>
        <td style="width:540px;padding: 10px 15px;text-align: justify;">
        <?php
			if (!empty($nama_projek)) {
				$no = 1;
				foreach ($nama_projek as $n_p) {
				    $q_mapel = $this->db->query("SELECT catatan_final FROM t_catatan_projek
                                        WHERE id_kelompok = '" . $n_p['p_singkat'] . "' AND ta = '" . $tasm . "' AND id_siswa= '" . $det_siswa['idsiswa'] . "'")->result_array();
                                    foreach ($q_mapel as $i) {
                                        echo $i['catatan_final'];
                                        
                                    }
				}
			}
        ?>
        </td>
    </tr>
</table>
<page backtop="30mm" backbottom="7mm" backleft="10mm" backright="10mm"
	backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
    <page_footer> 
       <table>
    <tr>
        <td style="width:50px"></td>
        <td style="width:400px"><i><?php echo $det_siswa['nama']; ?></i></td>
        <td style="width:550px"><i><?php echo strtoupper($wali_kelas['nmkelas']); ?></i></td>
        <td style="width:80px"><i>[[page_cu]]</i></td>
    </tr>
    <tr>
        <td style="width:50px;height:20px" colspan="3"></td>
    </tr>
</table>
    </page_footer> 
	<table class="table">
		<thead>
			<tr>
				<th style="width:680px">Parents Reflection</th>
			</tr>
		</thead>
		<tbody>
            <tr>
				<td style="height:100px">1. Apa saja pencapaian yang telah saya lihat dalam perkembangan anak saya selama ini?</td>
				
			</tr>
			<tr>
				<td style="height:100px">2. Apakah ada hal yang ingin saya komunikasikan kepada guru untuk lebih memahami kebutuhan anak saya?</td>
				
			</tr>
			<tr>
				<td style="height:100px">3. Langkah-langkah apa yang dapat saya lakukan untuk membantu anak saya mengembangkan hal tersebut?</td>
				
			</tr>
		</tbody>
	</table>
	<br><br>
	<table>
		<tr>
			<td colspan="9">
				<b>D. Ekstrakurikuler</b>
			</td>
		</tr>
		<tr>
			<td colspan="9">
				<br>
			</td>
		</tr>
	</table>
	<table class="table">
		<thead>
			<tr>
				<th>No</th>
				<th style="width:150px">Kegiatan Ekstrakurikuler</th>
				
				<th style="width:490px">Deskripsi</th>
			</tr>
		</thead>
		<tbody>
			<?php
			if (!empty($nilai_ekstra)) {
				$no = 1;
				foreach ($nilai_ekstra as $ne) {

					?>
					<tr>
						<td class="ctr">
							<?php echo $no; ?>
						</td>
						<td>
							<?php echo $ne['nama']; ?>
						</td>
						
						<td style="width:430px">
							<?php echo $ne['desk']; ?>
						</td>
					</tr>
					<?php
					$no++;
				}
			} else {
				echo '<tr><td colspan="4">-</td></tr>';
			}
			?>
		</tbody>
	</table>
	<br><br>
	<table>
	    <tr>
			<td colspan="9"><b>E. Prestasi</b></td>
		</tr>
		<tr>
			<td colspan="9">
				<br>
			</td>
		</tr>
	</table>
	<table class="table">
			<thead>
    			<tr>
    				<th style="width:50px">No</th>
    				<th style="width:110px">Jenis Prestasi</th>
    				<th style="width:490px">Deskripsi</th>
    			</tr>
			</thead>
			<tbody>
			    <?php
			if (!empty($prestasi)) {
				$no = 1;
				foreach ($prestasi as $p) {
					?>
					<tr>
						<td>
							<?php echo $no; ?>
						</td>
						<td style="width:110px">
							<?php echo $p['jenis']; ?>
						</td>
						<td style="width:430px">
							<?php echo $p['keterangan']; ?>
						</td>
					</tr>
					<?php
					$no++;
				}
			} else {
				echo '<tr><td colspan="3">-</td></tr>';
			}
			?>
			</tbody>
	</table>
	<br><br>
	<table>
	    <tr>
			<td colspan="9"><b>F. Ketidakhadiran</b></td>
		</tr>
		<tr>
			<td colspan="9">
				<br>
			</td>
		</tr>
	</table>
	<table class="table">
					<tr>
						<td style="width:400px">Sakit</td>
						<td style="width:260px" class="ctr">
							<?php echo $nilai_absensi['s']; ?> hari
						</td>
					</tr>
					<tr>
						<td style="width:400px">Izin</td>
						<td style="width:260px" class="ctr">
							<?php echo $nilai_absensi['i']; ?> hari
						</td>
					</tr>
					<tr>
						<td style="width:400px">Tanpa Keterangan</td>
						<td style="width:260px" class="ctr">
							<?php echo $nilai_absensi['a']; ?> hari
						</td>
					</tr>
				</table>
<page backtop="30mm" backbottom="7mm" backleft="10mm" backright="10mm"
	backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
    <page_footer> 
       <table>
    <tr>
        <td style="width:50px"></td>
        <td style="width:400px"><i><?php echo $det_siswa['nama']; ?></i></td>
        <td style="width:550px"><i><?php echo strtoupper($wali_kelas['nmkelas']); ?></i></td>
        <td style="width:80px"><i>[[page_cu]]</i></td>
    </tr>
    <tr>
        <td style="width:50px;height:20px" colspan="3"></td>
    </tr>
</table>
    </page_footer> 
	<table>
		<tr>
			<td colspan="9"><b>G. Lain-lain / Informasi Guru</b></td>
		</tr>
		<tr>
			<td colspan="6" style="border: solid 1px #000; padding: 20px 10px; width:640px;text-align: justify;">
				<?php echo $catatan['catatan_wali_final']; ?>
			</td>
		</tr>
		<tr>
			<td colspan="6"><br><br></td>
		</tr>
	</table>
	<table>
		<tr>
			<td style="width:200px;text-align: center;">
            Acknowledged by,
				<br><br><br><br><br><br>
				<u><b>
						<?php echo $det_raport['nama_kepsek']; ?>
					</b></u><br>
				Preschool Principal
				<br>
			</td>
			<td style="width:200px;text-align: center;">

			</td>
			<td></td>
			<td style="text-align: center;">
				<?php
				if ($wali_kelas['tingkat'] != 9) {
					?>
					<?php echo $this->config->item('kota'); ?>,
					<?php echo tjs($det_raport['tgl_raport'], "l"); ?><br>
				<?php } else { ?>
					<?php echo $this->config->item('kota'); ?>,
					<?php echo tjs($det_raport['tgl_raport_kelas3'], "l"); ?><br>
				<?php } ?>
				<br><br><br><br><br>
				<u><b>
						<?php echo $wali_kelas['nmguru']; ?><br>
					</b></u>Homeroom Teacher<br>
			</td>
		</tr>
        <tr>
			<td style="text-align: center;">
			</td>
			<td style="text-align: center;">
            Mengetahui,<br>
            Orangtua / Wali
				<br><br><br><br><br><br>
				<u><b>(&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;)
					</b></u><br><br>
				Tgl:....................................
				<br>
			</td>
			<td></td>
			<td style="text-align: center;">
			</td>
		</tr>
	</table>
</page>