<page backtop="7mm" backbottom="17mm" backleft="25mm" backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
	<page_header><br>

	</page_header>
	<style type="text/css">
		body {
			font-family: arial;
			font-size: 11pt;
			width: 8.5in
		}

		hr {
			background-color: white;
			margin: 0 0 45px 0;
			max-width: 600px;
			border-width: 0;
		}

		hr.s1 {
			height: 5px;
			border-top: 1px solid black;
			border-bottom: 2px solid black;
		}

		hr.s2 {
			height: 9px;
			border-top: 2px solid black;
			border-bottom: 4px solid black;
		}

		hr.s3 {
			height: 14px;
			border-top: 4px solid black;
			border-bottom: 8px solid black;
		}

		hr.s4 {
			height: 14px;
			border-top: 2px solid black;
			border-bottom: 9px solid black;
		}

		hr.s5 {
			height: 5px;
			border-top: 2px solid black;
			border-bottom: 1px solid black;
		}

		hr.s6 {
			height: 9px;
			border-top: 4px solid black;
			border-bottom: 2px solid black;
		}

		hr.s7 {
			height: 14px;
			border-top: 8px solid black;
			border-bottom: 4px solid black;
		}

		hr.s8 {
			height: 12px;
			border-top: 7px solid black;
			border-bottom: 1px solid black;
		}

		hr.s9 {
			height: 6px;
			border-top: 2px solid black;
			border-bottom: 2px solid black;
		}

		.table {
			border-collapse: collapse;
			border: solid 1px #999;
			width: 100%;
			font-size: 9pt;
		}

		.table tr td,
		.table tr th {
			border: solid 1px #000;
			padding: 3px;
		}

		.table tr th {
			font-weight: bold;
			text-align: center
		}

		.rgt {
			text-align: right;
		}

		.ctr {
			text-align: center;
		}

		.tbl {
			font-weight: bold
		}

		table tr td {
			vertical-align: top
		}

		.font_kecil {
			font-size: 12px
		}
	</style>
	<table>
		<tr>
			<td colspan="9" style="width: 650px;">
				<p>
				<h5 class="font_kecil" style="text-align: center;"><img src="https://report.mhis.link/images/Logo-MH-Transparan-01.png"
						width="120"><br>LAPORAN PERKEMBANGAN PESERTA DIDIK</h5>
				</p>

			</td>
		</tr>

	</table>
	<table style="font-weight: bold;">
        <tr>
            <td style="width:130px">Name</td>
            <td style="width:280px">:  <?= $det_siswa['nama']; ?></td>
            <td style="width:130px">Tahun Ajaran</td>
            <td style="width:280px">:  <?= $ta; ?></td>
        </tr>
        <tr>
            <td style="width:130px">Nomor Induk Siswa</td>
            <td style="width:280px">:  <?=$det_siswa['nis']?>/<?= $det_siswa['nisn']?></td>
            <td style="width:130px">Fase</td>
            <td style="width:280px">:  Pondasi</td>
        </tr>
        <tr>
            <td style="width:130px">Kelas</td>
            <td style="width:280px">:  <?=$wali_kelas['nmkelas']?>/<?= $wali_kelas['tingkat']?></td>
            <td style="width:130px">Tinggi Badan</td>
            <td style="width:280px">:  <?=$tubuh['t']?> cm</td>
        </tr>
        <tr>
            <td style="width:130px">Semester</td>
            <td style="width:280px">:  <?=$semester?></td>
            <td style="width:130px">Berat Badan</td>
            <td style="width:280px">:   <?=$tubuh['b']?> KG</td>
        </tr>
    </table>
	<br><br>
	<table>
	    <tr>
			<td colspan="9"><b>A. Nilai Agama dan Budi Pekerti</b></td>
		</tr>
	</table>
	<table class="table">
			<thead>
				<tr>
					<th style="padding: 15px 10px;width:200px" colspan="2">Indikator</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Mulai Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sedang Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Berkembang Sesuai Harapan</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sangat Berkembang</th>
							
				</tr>
			</thead>
			<tbody>
			    	<?php echo $nna; ?>
				<tr>
				    <td colspan="10" style="width:480px">Teacher’s Note:<br><br>
				    <?php echo $ta_catatan_nna_final; ?></td>
				</tr>
			</tbody>
	</table>
	<br><br>
	<table>
	    <tr>
			<td colspan="9"style="width:350px;"><b>B. Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni</b></td>
		</tr>
		<tr>
		    <td colspan="2"style="width:15px;"></td>
			<td colspan="7"><b>1. Berbahasa</b></td>
		</tr>
	</table>
	<table class="table">
			<thead>
				<tr>
					<th style="padding: 15px 10px;width:200px" colspan="2">Indikator</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Mulai Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sedang Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Berkembang Sesuai Harapan</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sangat Berkembang</th>
							
				</tr>
			</thead>
			<tbody>
			    <?php echo $bi; ?>
				<tr>
				    <td colspan="10" style="width:480px">Teacher’s Note:<br><br>
				    <?php echo $ta_catatan_bi_final; ?></td>
				</tr>
			</tbody>
	</table>
	<br><br>
	<table>
		<tr>
		    <td colspan="2"></td>
			<td colspan="7"><b>2. The World Around Us (Arts and Science)</b></td>
		</tr>
	</table>
	<table class="table">
			<thead>
				<tr>
					<th style="padding: 15px 10px;width:200px" colspan="2">Indikator</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Mulai Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sedang Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Berkembang Sesuai Harapan</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sangat Berkembang</th>
							
				</tr>
			</thead>
			<tbody>
			    <?php echo $as; ?>
				<tr>
				    <td colspan="10" style="width:480px">Teacher’s Note:<br><br>
				    <?php echo $ta_catatan_as_final; ?></td>
				</tr>
			</tbody>
	</table>
	<br><br>
	<nobreak>
	<table>
		<tr>
		    <td colspan="2"></td>
			<td colspan="7"><b>3. Math</b></td>
		</tr>
	</table>
	<table class="table">
			<thead>
				<tr>
					<th style="padding: 15px 10px;width:200px" colspan="2">Indikator</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Mulai Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sedang Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Berkembang Sesuai Harapan</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sangat Berkembang</th>
							
				</tr>
			</thead>
			<tbody>
			    <?php echo $math; ?>
				<tr>
				    <td colspan="10" style="width:480px">Teacher’s Note:<br><br>
				    <?php echo $ta_catatan_math_final; ?></td>
				</tr>
			</tbody>
	</table>
	</nobreak>
	<br><br>
	<nobreak>
	<table>
	    <tr>
			<td colspan="9"><b>C. Jati Diri</b></td>
		</tr>
		<tr>
		    <td colspan="2"></td>
			<td colspan="7"><b>1. Sosial-Emosional dan Kemandirian</b></td>
		</tr>
	</table>
	<table class="table">
			<thead>
				<tr>
					<th style="padding: 15px 10px;width:200px" colspan="2">Indikator</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Mulai Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sedang Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Berkembang Sesuai Harapan</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sangat Berkembang</th>
							
				</tr>
			</thead>
			<tbody>
			    <?php echo $sek; ?>
				<tr>
				    <td colspan="10" style="width:480px">Teacher’s Note:<br><br>
				    <?php echo $ta_catatan_sek_final; ?></td>
				</tr>
			</tbody>
	</table>
	</nobreak>
	<br><br>
	<nobreak>
	<table>
		<tr>
		    <td colspan="2"></td>
			<td colspan="7"><b>2. Fisik Motorik</b></td>
		</tr>
	</table>
	<table class="table">
			<thead>
				<tr>
					<th style="padding: 15px 10px;width:200px" colspan="2">Indikator</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Mulai Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sedang Berkembang</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Berkembang Sesuai Harapan</th>
					<th style="padding: 15px 10px;width:55px" colspan="2">Sangat Berkembang</th>
							
				</tr>
			</thead>
			<tbody>
			    <?php echo $fimo; ?>
				<tr>
				    <td colspan="10" style="width:480px">Teacher’s Note:<br><br>
				    <?php echo $ta_catatan_fimo_final; ?></td>
				</tr>
			</tbody>
	</table>
	</nobreak>
	<page backtop="7mm" backbottom="17mm" backleft="25mm" backimg="https://report.mhis.link/images/hanya_logo_op.png" backimgw="50%">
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
				
				<th style="width:430px">Deskripsi</th>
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
	</table>
	<table class="table">
			<thead>
    			<tr>
    				<th style="width:50px">No</th>
    				<th style="width:110px">Jenis Prestasi</th>
    				<th style="width:430px">Deskripsi</th>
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
	</table>
	<table class="table">
					<tr>
						<td style="width:400px">Sakit</td>
						<td style="width:210px" class="ctr">
							<?php echo $nilai_absensi['s']; ?> hari
						</td>
					</tr>
					<tr>
						<td style="width:400px">Izin</td>
						<td style="width:210px" class="ctr">
							<?php echo $nilai_absensi['i']; ?> hari
						</td>
					</tr>
					<tr>
						<td style="width:400px">Tanpa Keterangan</td>
						<td style="width:210px" class="ctr">
							<?php echo $nilai_absensi['a']; ?> hari
						</td>
					</tr>
				</table>
	<br><br>
	<table>
		<tr>
			<td colspan="9"><b>G. Lain-lain / Informasi Guru</b></td>
		</tr>
		<tr>
			<td colspan="6" style="border: solid 1px #000; padding: 20px 10px; width:600px;">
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