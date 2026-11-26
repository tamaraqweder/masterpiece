
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Smart Queue</title>

    <link rel="stylesheet"
          href="{{ asset('css/smart-queue/design-tokens.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/smart-queue/typography.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F7F5F0;
            padding: 24px;
            font-family: 'Inter', Arial, sans-serif;
        }

        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 950px;
            max-width: 100%;
            min-height: 540px;
            background: #FFFDF9;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(31, 41, 55, .1);
        }

        .login-brand {
            position: relative;
            overflow: hidden;
            background: #195D82;
            color: white;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-brand h1 {
            color: white;
            font-size: 42px;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }

        .login-brand p {
            color: #E7F4FC;
            font-size: 17px;
            position: relative;
            z-index: 1;
        }

        .circle-one {
            position: absolute;
            width: 220px;
            height: 220px;
            background: #F4B400;
            border-radius: 50%;
            top: -90px;
            right: -70px;
        }

        .circle-two {
            position: absolute;
            width: 200px;
            height: 200px;
            background: #FF6B35;
            border-radius: 50%;
            bottom: -90px;
            left: -60px;
        }

        .login-form {
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            color: #1F2937;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #6B7280;
            margin-bottom: 32px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #D4CEC5;
            border-radius: 10px;
            background: white;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #2B8CBE;
            box-shadow: 0 0 0 3px rgba(43, 140, 190, .15);
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #21739F;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .login-button:hover {
            background: #195D82;
        }

        .error-message {
            background: #FDEDEC;
            color: #912018;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #6B7280;
        }

        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-brand {
                padding: 32px;
                min-height: 200px;
            }

            .login-brand h1 {
                font-size: 30px;
            }

            .login-form {
                padding: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-brand">

            <div class="circle-one"></div>
            <div class="circle-two"></div>

            <h1>Smart Queue</h1>

            <p>Children's Museum</p>

            <p style="margin-top: 16px;">
                Discover. Learn. Explore.
            </p>

        </div>

        <div class="login-form">

            <h2>Welcome Back!</h2>

            <p class="login-subtitle">
                Sign in to your admin account.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">

                @csrf

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Enter your email"
                           autocomplete="username"
                           required>

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password"
                           required>

                </div>

                <button type="submit" class="login-button">
                    Sign In
                </button>

            </form>

            <div class="login-footer">
                Children's Museum Smart Queue System
            </div>

        </div>

    </div>

</body>
</html>
