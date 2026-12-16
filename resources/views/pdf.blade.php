<h3>Customer Details</h3>
@foreach ($records as $record)
<div class="wrapper">
    <div>Customer Name: {{ $record->name }}</div>
    <div>Customer Email: {{ $record->email }}</div>
    <div>Customer Location: {{ $record->location }}</div>
    <div>Budget: Rs. {{ $record->budget }}</div>
    <div>Created: {{ $record->created_at }}</div>
</div>
@endforeach

<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
    }
    h3 {
        text-align: center;
    }
    .wrapper{
        border: 1px solid #000;
        padding: 10px;
        margin-bottom: 10px;
    }
</style>