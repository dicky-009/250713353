var nodeLuas;
var nodekeliling;

function init() {
    nodeLuas = document.getElementById("hasilLuas").firstChild;
    nodekeliling = document.getElementById("hasilKeliling").firstChild;
    hitungGeometri();
}

function hitungGeometri() {
    var p = parseFloat(document.getElementById("panjang").value);
    var l = parseFloat(document.getElementById("lebar").value);
    var luas = p * l;
    var keliling = 2 * (p + l);

    nodeLuas.data = luas;
    nodekeliling.data = keliling;
}