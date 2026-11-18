<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen Sek</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .form-input {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 0.25rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: #374151;
            box-sizing: border-box;
        }
        .form-label {
            font-size: 0.75rem;
            color: #6b7280;
        }
        .form-label-block {
            display: block;
            font-size: 0.75rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }
        .btn-primary {
            cursor: pointer;
            border-radius: 0.25rem;
            background-color: #000000;
            color: #ffffff;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-secondary {
            cursor: pointer;
            border: 1px solid #d1d5db;
            color: #374151;
            font-size: 0.875rem;
            border-radius: 0.25rem;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-action-sm {
            display: inline-flex;
            min-height: 2.75rem;
            align-items: center;
            background-color: #000000;
            color: #ffffff;
            font-size: 0.75rem;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
            border-radius: 0.25rem;
        }
        .btn-text-action {
            cursor: pointer;
            font-size: 0.75rem;
            color: #4b5563;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-900">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <x-sidebar />

        {{-- Main Area --}}
        <div class="ml-52 flex-1 flex flex-col">
            {{-- Flash Message --}}
            @if(session('success'))
                <div class="mx-6 mt-4 bg-green-50 border border-green-300 text-green-800 text-sm px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Page Content --}}
            <main class="p-6 flex-1">
                {{ $slot }}
            </main>
        </div>

    </div>

</body>

</html>
