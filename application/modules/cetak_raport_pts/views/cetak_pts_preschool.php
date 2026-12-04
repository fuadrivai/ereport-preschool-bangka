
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
            <p style="text-align: center; margin-left:180px;"><b>Students' Mid Semester Progress Report of <?php echo $semester; ?> Semester<br>
            <?php if($semester ==1){ ; ?>July - October<?php }else{?>January - March<?php } ?> <?php echo $ta; ?> School Year<br>
            Mutiara Harapan Islamic Preschool</b></p>
        </td>
    </tr>
</table>
<br><br>
<table style="font-weight: bold;">
    <tr>
        <td style="width:150px">Name</td>
        <td style="width:450px">:  <?= $det_siswa['nama']; ?></td>
        <td style="width:150px">Tahun Ajaran</td>
        <td style="width:450px">:  <?= $ta; ?></td>
    </tr>
    <tr>
        <td style="width:150px">Nomor Induk Siswa</td>
        <td style="width:450px">:  <?=$det_siswa['nis']?>/<?= $det_siswa['nisn']?></td>
        <td style="width:150px">Fase</td>
        <td style="width:450px">:  Pondasi</td>
    </tr>
    <tr>
        <td style="width:150px">Kelas</td>
        <td style="width:450px">:  <?=$wali_kelas['nmkelas']?>/<?= $wali_kelas['tingkat']?></td>
        <td style="width:150px">Tinggi Badan</td>
        <td style="width:450px">:  <?=$tubuh['t']?> cm</td>
    </tr>
    <tr>
        <td style="width:150px">Semester</td>
        <td style="width:450px">:  <?=$semester?></td>
        <td style="width:150px">Berat Badan</td>
        <td style="width:450px">:   <?=$tubuh['b']?> KG</td>
    </tr>
</table>
<br><br>
<table class="table">
    <tr style="font-weight: bold;text-align: center;">
        <td style="width:90px;padding: 10px 5px;">Aspect of Development</td>
        <td style="padding: 10px 5px;">Progress</td>
        <td style="padding: 10px 5px;">Need to Improve</td>
    </tr>
    <tr>
        <td style="width:90px;padding: 10px 5px;">Nilai Agama dan Budi Pekerti</td>
        <?php echo $ta_catatan_nna; ?>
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
        <td style="padding: 10px 5px;">Need to Improve</td>
    </tr>
    <tr>
        <td style="width:90px;padding: 10px 5px;">Jati Diri</td>
        <?php echo $ta_catatan_sek; ?>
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
        <td style="padding: 10px 5px;">Need to Improve</td>
    </tr>
    <tr>
        <td style="width:90px;padding: 10px 5px;">Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni</td>
        <?php echo $ta_catatan_bi; ?>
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
    <table width="100%" style="border-collapse:collapse; border:1px solid black;">
    <tr>
        <th style="border:1px solid black; text-align:center; height:20px; width:100%;padding:5px;">
            Parents Reflection
        </th>
    </tr>
    <tr>
        <td style="border:1px solid black; height:50px; vertical-align:top; width:100%;padding:5px;">
            1. Apa saja pencapaian yang telah saya lihat dalam perkembangan anak saya selama ini?
        </td>
    </tr>
    <tr>
        <td style="border:1px solid black; height:50px; vertical-align:top; width:100%;padding:5px;">
            2. Apakah ada hal yang ingin saya komunikasikan kepada guru untuk lebih memahami kebutuhan anak saya?
        </td>
    </tr>
    <tr>
        <td style="border:1px solid black; height:50px; vertical-align:top; width:100%;padding:5px;">
            3. Langkah-langkah apa yang dapat saya lakukan untuk membantu anak saya mengembangkan hal tersebut?
        </td>
    </tr>
</table>
<table>
		<tr>
			<td style="width:300px;text-align: center;">
            Acknowledged by,
				<br><br><br><br><br><br>
				<u><b>
						<?php echo $det_raport['nama_kepsek']; ?>
					</b></u><br>
				Preschool Principal
				<br>
			</td>
			<td style="width:380px;text-align: center;">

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