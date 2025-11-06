@component('mail::message')
Yth. Bapak/Ibu Nasabah Pegadaian,

Kami dari Pegadaian Simpang 6 Cabang Rantauprapat ingin menginformasikan bahwa
SBG nomor **{{ $nasabah->no_sbg }}** akan jatuh tempo pada tanggal **{{ \Carbon\Carbon::parse($nasabah->tanggal_jatuh_tempo)->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}**.

Dimohon untuk melakukan pembayaran atau perpanjangan melalui kanal resmi Pegadaian (Bank Mandiri, BRI, Indomaret, Alfamart, dan lainnya).

Apabila pembayaran telah dilakukan, silakan abaikan pesan ini.

Terima kasih.  
**Pegadaian Simpang 6 Cabang Rantauprapat**
@endcomponent
