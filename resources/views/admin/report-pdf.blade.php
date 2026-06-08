<!DOCTYPE html>
<html>
<head>

    <title>Library Report</title>

    <style>

        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .stats {
            margin-bottom: 30px;
        }

        .stats p {
            margin: 6px 0;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th {
            background: #f3f3f3;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

    </style>

</head>
<body>

    <h1> Smart Library Management Report</h1>

    <div class="stats">

        <p><strong>Total Books:</strong> {{ $totalBooks }}</p>

        <p><strong>Total Students:</strong> {{ $totalStudents }}</p>

        <p><strong>Approved Borrowings:</strong> {{ $approvedBorrowings }}</p>

        <p><strong>Pending Borrowings:</strong> {{ $pendingBorrowings }}</p>

        <p><strong>Rejected Borrowings:</strong> {{ $rejectedBorrowings }}</p>

        <p><strong>Available Books:</strong> {{ $availableBooks }}</p>

        <p><strong>Borrowed Books:</strong> {{ $borrowedBooks }}</p>

    </div>

    <h2>Borrowing Records</h2>

    <table>

        <thead>

            <tr>

                <th>Student</th>
                <th>Book</th>
                <th>Borrow Date</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($borrowings as $borrow)

                <tr>

                    <td>{{ $borrow->user->name ?? 'Deleted User' }}</td>

                    <td>{{ $borrow->book->title ?? 'Deleted Book' }}</td>

                    <td>{{ $borrow->borrow_date }}</td>

                    <td>{{ ucfirst($borrow->status) }}</td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>