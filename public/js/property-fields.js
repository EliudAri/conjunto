function togglePropertyFields() {
    const tipo = document.getElementById('tipo').value;
    const torreFields = document.getElementById('torreFields');
    const casaFields = document.getElementById('casaFields');

    if (tipo === 'torre') {
        torreFields.classList.remove('hidden');
        casaFields.classList.add('hidden');
        document.getElementById('torre').required = true;
        document.getElementById('apartamento').required = true;
        document.getElementById('casa_numero').required = false;
    } else if (tipo === 'casa') {
        torreFields.classList.add('hidden');
        casaFields.classList.remove('hidden');
        document.getElementById('torre').required = false;
        document.getElementById('apartamento').required = false;
        document.getElementById('casa_numero').required = true;
    } else {
        torreFields.classList.add('hidden');
        casaFields.classList.add('hidden');
        document.getElementById('torre').required = false;
        document.getElementById('apartamento').required = false;
        document.getElementById('casa_numero').required = false;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    togglePropertyFields();
});
