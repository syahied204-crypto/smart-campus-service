<?php require 'config.php'; need();
function pdf($lines) {
  $c="BT /F1 9 Tf 30 810 Td 13 TL\n";
  foreach ($lines as $l) { $l=@iconv('UTF-8','windows-1252//TRANSLIT',mb_strimwidth($l,0,100,'...')); $l=str_replace(['\\','(',')'],['\\\\','\\(','\\)'],$l); $c.="($l) Tj T*\n"; }
  $c.='ET';
  $o=['<</Type/Catalog/Pages 2 0 R>>','<</Type/Pages/Kids[3 0 R]/Count 1>>','<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>',
     '<</Length '.strlen($c).">>stream\n$c\nendstream",'<</Type/Font/Subtype/Type1/BaseFont/Courier>>'];
  $out="%PDF-1.4\n"; $off=[];
  foreach ($o as $i=>$b) { $off[]=strlen($out); $out.=($i+1)." 0 obj\n$b\nendobj\n"; }
  $x=strlen($out); $out.="xref\n0 ".(count($o)+1)."\n0000000000 65535 f \n";
  foreach ($off as $f) $out.=sprintf("%010d 00000 n \n",$f);
  return $out."trailer<</Size ".(count($o)+1)."/Root 1 0 R>>\nstartxref\n$x\n%%EOF";
}
$rows=$pdo->query('SELECT r.id,r.status,r.created_at,s.name service,us.name uname FROM requests r JOIN services s ON s.id=r.service_id JOIN users us ON us.id=r.user_id '.scope().' ORDER BY r.id DESC LIMIT 55')->fetchAll();
$L=['LAPORAN LAYANAN KAMPUS - '.date('d/m/Y H:i'),'Pengguna: '.user()['name'].' ('.user()['role'].')',str_repeat('-',90)];
foreach ($rows as $r) $L[]=sprintf('#%-4d %-10s %-20s %-30s %s',$r['id'],$r['status'],$r['uname'],$r['service'],$r['created_at']);
header('Content-Type: application/pdf'); header('Content-Disposition: attachment; filename="laporan-layanan.pdf"'); echo pdf($L);
