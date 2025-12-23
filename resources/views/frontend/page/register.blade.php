@extends('layouts.frontend')
@section('title', 'BinaryAiTrade - Register')
<style>
    input{
        display: block !important;
        width: 90% !important;
        margin: auto !important;
    }

    label{
        padding: 1rem;
    }
</style>
@section('content')

    <div style="max-width: 450px; margin: 2rem auto; display: flex; flex-direction: column; justify-content: center;  ">
        <h2 style="text-align: center; margin-bottom: 1.3rem;">CREATE AN ACCOUNT</h2>
        <form action="{{route('bat.register')}}" method="post">
            @csrf
            <label for="firstname">Firstname</label>
            <input type="text" id="firstname" name="firstName">
            @error('firstName')
                <span class="alert alert-danger">{{$message}}</span>
            @enderror

            <label for="lastname">Lastname</label>
            <input type="text" id="lastname" name="lastName">
            @error('lastName')
                <span class="alert alert-danger">{{$message}}</span>
            @enderror

            <div class="w-full mx-auto mt-5">
                <livewire:country />
            </div>

            <label for="email" style="margin-top: 1rem;">E-mail</label>
            <input type="email" id="one" name="email">
            @error('email')
                <span class="alert alert-danger">{{$message}}</span>
            @enderror

            <label for="email" style="margin-top: 1rem;">Password</label>
            <input type="password" id="two" name="password">
            @error('password')
                <span class="alert alert-danger">{{$message}}</span>
            @enderror

            <label for="email" style="margin-top: 1rem;">Confirm password</label>
            <input type="password" id="three" name="password_confirmation">
            @error('password_confirmation')
                <span class="alert alert-danger">{{$message}}</span>
            @enderror

            @error('terms')
                <span class="alert alert-danger">{{$message}}</span>
            @enderror
            <label>
            <input type="checkbox" name="terms" value="1" /> I accept the <a href="#">Terms and Conditions</a>
            </label>
            <label for="">
                <a href="{{url('login')}}">Already have an account? Login</a>
            </label>
            <input type="hidden" name="ref" id="referral-code">
            <input type="hidden" name="loanRef" id="loan-referral-code">

            <button type="submit">OPEN AN ACCOUNT</button>
        </form>
    </div>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const referralCode = urlParams.get('ref');

    if (referralCode) {
        const expiryDate = new Date();
        expiryDate.setMonth(expiryDate.getMonth() + 1);

        localStorage.setItem('referralCode', referralCode);
        localStorage.setItem('referralExpiry', expiryDate.getTime());
    }
</script>

<script>
    const storedCode = localStorage.getItem('referralCode');
    const storedExpiry = localStorage.getItem('referralExpiry');

    if (storedCode && storedExpiry) {
        const now = Date.now();
        if (now <= parseInt(storedExpiry)) {
            const ref = localStorage.getItem('referralCode');
        if (ref) {
            document.getElementById('referral-code').value = ref;
        }
        } else {
            // Code expired
            localStorage.removeItem('referralCode');
            localStorage.removeItem('referralExpiry');
        }
    }

</script>

<script>
  // First, store any new loan referral code from the URL
  const loanUrlParams = new URLSearchParams(window.location.search);
  const newLoanCode = loanUrlParams.get('loanRef');

  if (newLoanCode) {
    const expiryDate = new Date();
    expiryDate.setMonth(expiryDate.getMonth() + 1); // Set expiry one month ahead
    localStorage.setItem('LoanReferralCode', newLoanCode);
    localStorage.setItem('LoanReferralExpiry', expiryDate.getTime().toString());
  }

  // Now retrieve stored data and check validity
  const storedLoanCode = localStorage.getItem('LoanReferralCode');

  const storedLoanExpiry = localStorage.getItem('LoanReferralExpiry');
  if (storedLoanCode && storedLoanExpiry) {
    const now = Date.now();
    const expiryTimestamp = parseInt(storedLoanExpiry, 10);

    if (now <= expiryTimestamp) {
      const inputField = document.getElementById('loan-referral-code');
      if (inputField) {
        inputField.value = storedLoanCode;
        console.log('Loaded referral code:', storedLoanCode);
      }
    } else {
      // Expired: clean up storage
      localStorage.removeItem('LoanReferralCode');
      localStorage.removeItem('LoanReferralExpiry');
    }
  }
</script>

@endsection