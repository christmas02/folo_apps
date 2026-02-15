<!DOCTYPE html>
<html>
<head>
    <title></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
</head>
<style>
.page-break {
    page-break-after: always;
}
body{
    background: #fff;
    font-size: 10px;
}
.table{
    border: 1px solid #000;
}
.thead-dark th{
    border: 1px solid #000;
}
.thead-dark{
    text-transform: uppercase;
}
.tbody-dark td{
    border: 1px solid #000;
}

</style>
<body>
<div class="container">
    <table>
        <tr>
            <td style="width: 100px; padding: 10px; color:#000;">Evenement : {{$evenement->nom}}</td>
        </tr>
        <tr>
            <td style="width: 100px; padding: 10px; color:#000;">Lieu : {{$evenement->lieu}}</td>
        </tr>
        <tr>
            <td style="width: 100px; padding: 10px; color:#000;">Date et heure : {{$evenement->date}}, {{$evenement->heure}}</td>
        </tr>
    </table>
    <br>
    <table class="table" style="">
        <thead class="thead-dark">
            <tr>
            <th style="width: 150px; padding: 10px">Nom et prenom</th>
            <th style="width: 0px; padding: 10px">Sexe</th>
            <th style="width: 150px; padding: 10px">Adresse email</th>
            <th style="width: 50px; padding: 10px">Telephone</th>
            <th style="width: 50px; padding: 10px">Whatsapp</th>
            </tr>
        </thead>
        <tbody>
        @foreach($Listparticipant as $item)
            <tr class="tbody-dark">
                <td style="width: 150px; padding: 10px">{{ $item->nomprenom }}</td>
                <td style="width: 0px; padding: 10px">{{ $item->sexe }}</td>
                <td style="width: 150px; padding: 10px">{{ $item->email }}</td>
                <td style="width: 50px; padding: 10px">{{ $item->phone }}</td>
                <td style="width: 50px; padding: 10px">{{ $item->whatsapp }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>


</div>
</body>
</html>





