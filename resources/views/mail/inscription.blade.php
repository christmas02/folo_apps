<html>
    <head>
        <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        media="screen"
        />
    </head>
    <style>
        table{
            width: 700px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .header_logo{
            border-bottom: 1px solid black;
            padding-bottom: 20px;
            width: 100%;
        }
        .footer{
            background: #000;
            padding: 30px 20px;
            color: white;
        }
        .footer a{
            color: white;
            text-decoration: none;
            margin-bottom: 30px;
        }
        .contenus{
            padding: 40px 0px;
        }

    </style>
    <body>
        <div class="container">
            <table>
                <tr>
                    <td class="header_logo">
                        <img src="https://zetela.net/assets/images/logo.png" width="250">
                    </td>
                </tr>
                <tr > 
                    <td class="contenus">
                        <h3> Bonjour {{ $notifiable->name }} </h3>
                        <p> 
                        Votre compte à bien été crée. Cependant il doit être confirmer afin que vous puissez y accéder.
                        Merci de cliquer sur le lien suivant.
                        <a href="{{url('confirm/'.$notifiable->id.'/'.$notifiable->confirmation_token.'')}}" >Confirmer mon compte</a>
                        'Merci d\'utiliser notre plateforme'.
                        </p>
                        <br>
                        <p>Merci</p>
                        <br><br>
                        <i>L'équipe </i>
                    </td>
                </tr>
                <tr>
                    <td class="footer">
                        <a href="">www..com</a><br>
                        <a href="">+225 0748994945</a>
                        <span style="float: right;"> 
                            <a href=""><img src="site/img/facebook.png" width="30"></a>
                        </span>
                    </td>
                </tr>
                
            </table>
        </div>
    </body>
    <script src="https://code.jquery.com/jquery.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.min.js"></script>
</html>