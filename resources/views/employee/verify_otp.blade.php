@extends('layouts.app')

@section('content')
<style>
    .otp-wrapper { display: flex; justify-content: center; gap: 8px; margin-bottom: 24px; direction: ltr; }
    .otp-box { width: 50px; height: 65px; text-align: center; font-size: 26px; font-weight: 800; border: 2px solid #E8EBF0; border-radius: 12px; background: #FAFAF8; color: #111; transition: all 0.2s; }
    .otp-box:focus { border-color: #F5C400; background: #fff; box-shadow: 0 0 0 4px rgba(245,196,0,0.15); outline: none; transform: translateY(-2px); }
    .otp-box::placeholder { color: #D1D5DB; font-weight: 500; }
    .security-card { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.06); border: 1px solid #EAEBE6; max-width: 450px; margin: 40px auto; }
    .security-header { background: #111; padding: 40px 24px 30px; text-align: center; color: white; position: relative; }
    .lock-icon-wrap { background: #222; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; border: 2px solid #333; }
</style>

@php
    // Ambil sisa detik langsung dari Session (Sangat Akurat)
    $sisaDetik = session('otp_expires', 0) - time();
    if($sisaDetik < 0) { $sisaDetik = 0; }
@endphp

<div class="d-flex justify-content-center align-items-start pt-4" style="min-height: 80vh;">
   <div class="security-card w-100">
       <div class="security-header">
            <div class="lock-icon-wrap">
                <i class="bi bi-shield-lock-fill" style="color: #F5C400; font-size: 26px;"></i>
            </div>
            <h4 style="font-weight: 800; font-family:'Poppins', sans-serif;">Verifikasi Keamanan</h4>
            <p style="color: #9CA3AF; font-size: 13px; margin: 0;">Masukkan 6 digit kode OTP yang telah dikirimkan ke WhatsApp <br><strong style="color: #F5C400;">{{ $user->phone }}</strong></p>
       </div>
       
       <div style="padding: 32px 24px;">
           @if(session('error'))
               <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" style="border-radius: 10px; font-size: 13px; font-weight: 500; background:#FFF0F0; color:#B91C1C; border:none; border-left:4px solid #EF4444;">
                   <i class="bi bi-exclamation-triangle-fill fs-5"></i> {{ session('error') }}
               </div>
           @endif
           @if(session('success'))
               <div class="alert alert-success d-flex align-items-center gap-2 mb-4" style="border-radius: 10px; font-size: 13px; font-weight: 500; background:#ECFDF5; color:#065F46; border:none; border-left:4px solid #10B981;">
                   <i class="bi bi-check-circle-fill fs-5"></i> {{ session('success') }}
               </div>
           @endif

           {{-- onsubmit="return submitOtp(event)" akan mencegat Enter --}}
           <form action="{{ route('profile.otp.verify') }}" method="POST" id="otpForm" onsubmit="return submitOtp(event)">
               @csrf
               <input type="hidden" name="otp" id="hiddenOtp">
               
               <div class="otp-wrapper">
                   <input type="text" class="otp-box" maxlength="1" onkeyup="moveToNext(this, 'otp2', event)" id="otp1" placeholder="0" autofocus autocomplete="off">
                   <input type="text" class="otp-box" maxlength="1" onkeyup="moveToNext(this, 'otp3', event)" id="otp2" placeholder="0" autocomplete="off">
                   <input type="text" class="otp-box" maxlength="1" onkeyup="moveToNext(this, 'otp4', event)" id="otp3" placeholder="0" autocomplete="off">
                   <input type="text" class="otp-box" maxlength="1" onkeyup="moveToNext(this, 'otp5', event)" id="otp4" placeholder="0" autocomplete="off">
                   <input type="text" class="otp-box" maxlength="1" onkeyup="moveToNext(this, 'otp6', event)" id="otp5" placeholder="0" autocomplete="off">
                   <input type="text" class="otp-box" maxlength="1" onkeyup="moveToNext(this, null, event)" id="otp6" placeholder="0" autocomplete="off">
               </div>

               {{-- Ubah jadi type="submit" --}}
               <button type="submit" class="btn btn-dark w-100 py-3 mb-3" style="border-radius: 12px; font-weight: 700; background:#111;">
                   <i class="bi bi-shield-check me-1"></i> Verifikasi & Ganti Password
               </button>
           </form>

           <div class="text-center mt-4 pt-3" style="border-top: 1px dashed #F0F0EC;">
               <p style="font-size: 13px; color: #6B7280; margin-bottom: 8px;">
                   Waktu tersisa: <strong id="timer" style="color: #DC2626; font-family: monospace; font-size:16px;">05:00</strong>
               </p>
               
               <form action="{{ route('profile.otp.resend') }}" method="POST" id="resendForm">
                   @csrf
                   <button type="submit" id="btnResend" class="btn btn-link text-decoration-none p-0" style="font-size: 13.5px; font-weight: 700; color: #9CA3AF; transition: 0.2s;" disabled>
                       <i class="bi bi-arrow-clockwise"></i> Kirim Ulang Kode OTP
                   </button>
               </form>
           </div>
       </div>
   </div>
</div>

<script>
    // JS Geser Kursor & Hapus Mundur
    function moveToNext(current, nextFieldID, event) {
        if (current.value.length >= 1 && nextFieldID && event.key !== 'Backspace') {
            document.getElementById(nextFieldID).focus();
        }
    }
    
    document.querySelectorAll('.otp-box').forEach((box, index, boxes) => {
        box.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && box.value === '' && index > 0) {
                boxes[index - 1].focus();
            }
        });
        box.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

    // Mencegat submit agar data tergabung dulu
    function submitOtp(e) {
        let otpData = '';
        document.querySelectorAll('.otp-box').forEach(box => {
            otpData += box.value;
        });
        
        document.getElementById('hiddenOtp').value = otpData;
        
        if(otpData.length < 6) {
            e.preventDefault(); // Batalkan pengiriman
            alert("Harap lengkapi 6 digit OTP!");
            return false;
        }
        return true;
    }

    // JS Timer Anti Gagal Berbasis Detik Server
    let distanceSeconds = {{ $sisaDetik }};
    
    function updateTimerDisplay() {
        let timerElement = document.getElementById("timer");
        let btnResend = document.getElementById("btnResend");

        if (distanceSeconds <= 0) {
            timerElement.innerHTML = "KADALUWARSA";
            btnResend.disabled = false;
            btnResend.style.color = "#1D4ED8"; 
        } else {
            let minutes = Math.floor(distanceSeconds / 60);
            let seconds = Math.floor(distanceSeconds % 60);
            
            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = seconds < 10 ? "0" + seconds : seconds;
            
            timerElement.innerHTML = minutes + ":" + seconds;
            distanceSeconds--;
        }
    }

    updateTimerDisplay();
    if (distanceSeconds > 0) {
        let timerInterval = setInterval(function() {
            updateTimerDisplay();
            if(distanceSeconds < 0) clearInterval(timerInterval);
        }, 1000);
    }
</script>
@endsection