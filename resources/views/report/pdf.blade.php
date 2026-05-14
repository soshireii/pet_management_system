<!DOCTYPE html>

<head>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        table {
            width: 100%;
            text-align: center;
            border: 1;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 8px;
        }

        h1 {
            text-align: center;
        }

        thead {
            background-color: aquamarine;
        }
    </style>
</head>

<body>
    <h1>{{ $title }}</h1>
    <p>Generated: {{ now()->format('Y-m-d') }}</p>
    <div class="mb-4">
        <label><b>Total Pets:</b> {{ $pets->count() }}</label>
    </div>
    <div class="mb-4">
        <label><b>Total Male:</b> {{ $pets->where('gender', 'male')->count() }}</label>
    </div>
    <div class="mb-4">
        <label><b>Total Male:</b> {{ $pets->where('gender', 'female')->count() }}</label>
    </div>
    <table>
        <thead>
            <tr>
                <th>Pet Name</th>
                <th>Species</th>
                <th>Breed</th>
                <th>Gender</th>
                <th>Birthdate</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pets as $pet)
            <tr>
                <td>{{$pet->pet_name}}</td>
                <td>{{$pet->species}}</td>
                <td>{{$pet->breed}}</td>
                <td>{{$pet->gender}}</td>
                <td>{{$pet->birthdate}}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">No pets found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>