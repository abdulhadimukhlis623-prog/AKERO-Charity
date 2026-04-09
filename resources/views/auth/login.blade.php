<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #eef2f7, #f8fafc);
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* LEFT SIDE (8 columns) */
        .left {
            flex: 8;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            padding: 40px;
        }

        .left img {
            max-width: 90%;
            height: auto;
        }

        /* DIVIDER */
        .divider {
            width: 1px;
            background: linear-gradient(to bottom, transparent, #ccc, transparent);
        }

        /* RIGHT SIDE (4 columns) */
        .right {
            flex: 4;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 40px;
        }

        .login-card {
            width: 100%;
            max-width: 360px;
            padding: 30px;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .login-card h3 {
            text-align: center;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .login-card p {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #dcdcdc;
            font-size: 14px;
            transition: all 0.25s ease;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
            outline: none;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #4f46e5;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #4338ca;
        }

       @media (max-width: 992px) {

    .wrapper {
        flex-direction: column;
    }

    .left {
        display: flex;
        flex: none;
        width: 100%;
        padding: 20px;
    }

    .left img {
        max-width: 80%;
    }

    .divider {
        display: none;
    }

    .right {
        flex: none;
        width: 100%;
        padding: 20px;
    }
}

        @media (max-width: 480px) {
            .login-card {
                padding: 20px;
            }

            .login-card h3 {
                font-size: 20px;
            }
        }

    </style>
</head>

<body>

<div class="wrapper">

    <!-- LEFT IMAGE -->
    <div class="left">
        <img src="{{ asset('assets/images/login-images/login-cover.svg') }}" alt="Login Image">
    </div>

    <!-- DIVIDER LINE -->
    <div class="divider"></div>

    <!-- RIGHT FORM -->
    <div class="right">
        <div class="login-card">

            <h3>Admin Login</h3>
            <p>Please enter your credentials</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Button -->
                <button type="submit" class="btn">Login</button>

            </form>

        </div>
    </div>

</div>

</body>
</html>