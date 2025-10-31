<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questionnaire</title>
    <style>
        :root {
            --bg: #f6f8fb;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --primary: #2563eb;
            --primary-600: #1d4ed8;
            --ring: rgba(37, 99, 235, 0.25);
            --danger: #dc2626;
            --success: #16a34a;
            --border: #e5e7eb;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
                Ubuntu, Cantarell, 'Fira Sans', 'Droid Sans', 'Helvetica Neue', Arial, sans-serif;
            color: var(--text);
            background: radial-gradient(1200px 500px at 20% -10%, #eaf1ff, transparent),
                        radial-gradient(1000px 400px at 120% 10%, #fce7f3, transparent),
                        var(--bg);
            min-height: 100vh;
        }

        .container {
            max-width: 720px;
            margin: 32px auto;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 28px;
        }

        h1 {
            margin: 0 0 16px;
            font-size: 28px;
            letter-spacing: -0.02em;
        }
        p, .help { color: var(--muted); }

        .alert, .error {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 14px;
            border: 1px solid transparent;
            font-size: 14px;
        }
        .alert { 
            background: #ecfdf5; color: #065f46; 
            border-color: #a7f3d0; 
        }
        .error {
             background: #fef2f2; color: #7f1d1d; 
             border-color: #fecaca; 
            }
        .error ul {
             margin: 0; padding-left: 18px; 
            }


        form { margin-top: 8px; }

        .question { margin: 14px 0 18px; }
        .question label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .question input[type="text"] {
            width: 100%;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 15px;
            outline: none;
            transition: box-shadow .15s ease, border-color .15s ease, transform .05s ease;
        }
        .question input[type="text"]::placeholder { color: #9ca3af; }
        .question input[type="text"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--ring);
        }
        .question input[type="text"]:active { transform: translateY(0.5px); }

        .btn {
            appearance: none;
            border: none;
            border-radius: 999px;
            padding: 12px 18px;
            background: var(--primary);
            color: white;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background .15s ease, transform .05s ease, box-shadow .15s ease;
            box-shadow: 0 6px 16px rgba(37,99,235,0.25);
        }
        .btn:hover { background: var(--primary-600); }
        .btn:active { transform: translateY(1px); box-shadow: 0 4px 12px rgba(37,99,235,0.25); }
        .btn:focus { outline: none; box-shadow: 0 0 0 4px var(--ring); }

        @media (max-width: 640px) {
            .container { margin: 16px; padding: 20px; }
            h1 { font-size: 24px; }
        }
    </style>
    @csrf
</head>
<body>
<div class="container">
    <h1>Questionnaire</h1>

    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul style="margin:0; padding-left: 1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('questions.store') }}">
        @csrf

        @forelse($questions as $question)
            <div class="question">
                <label for="q_{{ $question->id }}">{{ $question->question_text }}</label>
                <input id="q_{{ $question->id }}" type="text" name="answers[{{ $question->id }}]" value="{{ old('answers.' . $question->id) }}" placeholder="Type your answer here" />
            </div>
        @empty
            <p>No questions available.</p>
        @endforelse

        @if($questions->isNotEmpty())
            <button class="btn" type="submit">Submit</button>
        @endif
    </form>
</div>
</body>
</html>


