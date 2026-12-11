
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Username Verification</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f3f5f7;
            font-family: Arial, sans-serif;
            color: #1f2937;
        }

        .verification-card {
            width: 400px;
            max-width: 90%;
            padding: 32px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .description {
            margin: 0 0 24px;
            font-size: 14px;
            color: #64748b;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #398449;
            box-shadow: 0 0 0 3px rgba(57, 132, 73, 0.12);
        }

        button {
            width: 100%;
            margin-top: 16px;
            padding: 12px;
            background-color: #228B22;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #2d6a3b;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .message {
            margin-top: 20px;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        .message.info,
        .message.success {
            background-color: #f0fdf4;
            color: #15803d;
        }

        .message.error {
            background-color: #fef2f2;
            color: #dc2626;
        }
    </style>
</head>

<body>

    <main class="verification-card">

        <h1>Username Verification</h1>
        <p class="description">
            Enter your username to continue.
        </p>

        <form id="verificationForm">

            <label for="username">User Name</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter username"
                autocomplete="off"
            >

            <button type="submit" id="submitButton">
                Submit
            </button>

        </form>

        <div id="resultMessage" class="message info" role="status">
            Key in username and click submit.
        </div>

    </main>

    <script src="verify_ajax.js"></script>

</body>
</html>
