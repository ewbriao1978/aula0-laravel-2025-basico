<!DOCTYPE html>
<html>

@php
    $nome = $dados_form['nomeForm'];
    $email = $dados_form['emailForm'];
    
@endphp
Nome: 
{{ $nome }}
<br>
Email:
{{ $email  }} 

</html>