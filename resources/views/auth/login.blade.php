<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Peminjaman Alat</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(
    135deg,
    #f8c8dc,
    #f6d365,
    #fda085);

    background-size:400% 400%;

    animation:bg 10s ease infinite;
}

@keyframes bg{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.card{

    width:400px;

    background:rgba(255,255,255,0.95);

    backdrop-filter:blur(10px);

    border-radius:25px;

    padding:35px;

    box-shadow:
    0 15px 40px rgba(0,0,0,.15);
}

.logo{

    text-align:center;
    margin-bottom:25px;
}

.logo i{
    font-size:55px;
    color:#ff7b54;
}

.logo h2{
    margin-top:10px;
    color:#333;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    color:#444;
    font-weight:600;
}

.input-box{
    position:relative;
}

.input-box input{

    width:100%;

    padding:12px 45px 12px 15px;

    border:2px solid #eee;

    border-radius:12px;

    outline:none;

    transition:.3s;
}

.input-box input:focus{
    border-color:#ff7b54;
}

.icon{
    position:absolute;
    right:15px;
    top:13px;
    color:#888;
}

.toggle-pass{
    cursor:pointer;
}

.btn-login{

    width:100%;

    border:none;

    padding:13px;

    border-radius:12px;

    background:
    linear-gradient(
    45deg,
    #ff7b54,
    #ffb26b);

    color:white;

    font-size:16px;

    font-weight:bold;

    cursor:pointer;

    transition:.3s;
}

.btn-login:hover{

    transform:translateY(-2px);

    box-shadow:
    0 10px 20px rgba(0,0,0,.15);
}

.error{
    background:#ffe5e5;
    color:red;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
}

.info{
    text-align:center;
    margin-top:20px;
    color:#666;
    font-size:13px;
}

</style>
</head>
<body>

<div class="card">

    <div class="logo">

        <i class="fas fa-toolbox"></i>

        <h2>Peminjaman Alat</h2>

    </div>

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <form action="/login" method="POST">

        @csrf

        <div class="form-group">

            <label>Username</label>

            <div class="input-box">

                <input
                type="text"
                name="username"
                required>

                <i class="fas fa-user icon"></i>

            </div>

        </div>

        <div class="form-group">

            <label>Password</label>

            <div class="input-box">

                <input
                type="password"
                id="password"
                name="password"
                required>

                <i
                class="fas fa-eye icon toggle-pass"
                onclick="togglePassword()"></i>

            </div>

        </div>

        <button class="btn-login">
            Login
        </button>

    </form>

    <div class="info">
        Sistem Peminjaman Alat UKK RPL
    </div>

</div>

<script>

function togglePassword(){

    let password =
    document.getElementById('password');

    let icon =
    document.querySelector('.toggle-pass');

    if(password.type === "password")
    {
        password.type = "text";

        icon.classList.remove('fa-eye');

        icon.classList.add('fa-eye-slash');
    }
    else
    {
        password.type = "password";

        icon.classList.remove('fa-eye-slash');

        icon.classList.add('fa-eye');
    }
}

</script>

</body>
</html>