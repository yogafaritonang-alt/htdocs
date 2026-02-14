//Yoga Febrianto Aritonang (240304089) 
//Thabita Isabela Simatupang (240304087) 
//Daniel Parlindungan Simbolon (240304076) 

function konfirmasiHapus() {
    return confirm("Apakah Anda yakin ingin menghapus data ini?");
}

function validasiSaran() {
    let nama = document.getElementById('nama').value;
    let pesan = document.getElementById('pesan').value;
    
    if(nama == "" || pesan == "") {
        alert("Nama dan Pesan tidak boleh kosong!");
        return false;
    }
    return true;
}