<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>HL7 Studio Pro</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

background:#1e1e1e;

color:white;

}

#editor{

height:700px;

border:1px solid #444;

}

</style>

</head>

<body>

<div class="container-fluid p-4">

<h2>

HL7 Studio Pro

</h2>

<p>

Editor HL7

</p>

<div id="editor"></div>

<button
class="btn btn-success mt-3">

Analizar HL7

</button>

</div>

<script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.52.2/min/vs/loader.js"></script>

<script>

require.config({

paths:{

vs:'https://cdn.jsdelivr.net/npm/monaco-editor@0.52.2/min/vs'

}

});

require(['vs/editor/editor.main'],function(){

monaco.editor.create(document.getElementById('editor'),{

theme:'vs-dark',

language:'plaintext',

automaticLayout:true,

minimap:{enabled:true},

fontSize:14,

value:`MSH|^~\\&|ONCOFARM|C1|HCIS|C1|20260611092651||SIU^S12^SIU_S12|c100232f-9cd2-4042-b0e0-1f336f2fb5ac|P|2.7|||AL|NE||8859/1
SCH||PruebaINF_20260612_1|||PRUEBAINF^ADM-PRUEBA INFORMATICA|||||||||||||||hl7hcis^admin^hl7hcis|||||1^Booked|1^Hospital 12 de Octubre
TQ1|1|||||13^min|20260702100000
PID|||90000300^^^HPHIS^PI^H12O
PV1||O|PRUEBAINF|||||||ADM||||||||CEX|PruebaINF_20260612_1
RGS|1||ADM^ADMISION
AIS|1||RCOMITE|20260702100000
AIG|1||1051077
AIL|1|A|^SALA_V`

});

});

</script>

</body>

</html>