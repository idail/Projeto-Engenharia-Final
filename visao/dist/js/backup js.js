// function encontrarServicosDentroDaReferencia(lista, referenciaSelecionada) {
  //   const refBase = normalizarReferencia(referenciaSelecionada);
  //   const partesBase = refBase.split('.');

  //   return lista.filter(item => {
  //     if (!item.referencia_orcamento_reserva) return false;

  //     const refItem = normalizarReferencia(item.referencia_orcamento_reserva);
  //     const partesItem = refItem.split('.');

  //     // Só queremos serviços (4 partes)
  //     if (partesItem.length !== 4) return false;

  //     // A referência base deve coincidir com o início da referência do serviço
  //     for (let i = 0; i < partesBase.length; i++) {
  //       if (partesItem[i] !== partesBase[i]) return false;
  //     }

  //     // Após a base, o próximo nível deve ser "000"
  //     const proximoNivelIndex = partesBase.length;
  //     if (partesItem[proximoNivelIndex] !== '000') return false;

  //     return true;
  //   });
  // }

  // function encontrarServicosReferenciaDoisDigitos(lista, referenciaSelecionada) {
  //   debugger;
  //   const refBase = normalizarReferencia(referenciaSelecionada); // Ex: 007.001
  //   const partesBase = refBase.split('.');

  //   return lista.filter(item => {
  //     if (!item.referencia_orcamento_reserva) return false;

  //     const refItem = normalizarReferencia(item.referencia_orcamento_reserva);
  //     const partesItem = refItem.split('.');

  //     // Deve ser serviço: 4 partes
  //     if (partesItem.length !== 4) return false;

  //     // Verifica início da referência
  //     for (let i = 0; i < partesBase.length; i++) {
  //       if (partesItem[i] !== partesBase[i]) return false;
  //     }

  //     // Próximo nível deve ser "000"
  //     const proximoNivelIndex = partesBase.length;
  //     if (partesItem[proximoNivelIndex] !== '000') return false;

  //     return true;
  //   });
  // }

  // function encontrarServicosReferenciaTresDigitos(lista, referenciaSelecionada) {
  //   debugger;
  //   const refBase = normalizarReferencia(referenciaSelecionada); // Ex: "010.002.001"
  //   const partesBase = refBase.split('.'); // ['010','002','001']

  //   return lista.filter(item => {
  //     if (!item.referencia_orcamento_reserva) return false;

  //     const refItem = normalizarReferencia(item.referencia_orcamento_reserva);
  //     const partesItem = refItem.split('.'); // ['010','002','001','001']

  //     // Queremos apenas serviços (devem ter 4 partes)
  //     if (partesItem.length !== 4) return false;

  //     // As primeiras partes devem bater com a referência base
  //     for (let i = 0; i < partesBase.length; i++) {
  //       if (partesItem[i] !== partesBase[i]) return false;
  //     }

  //     // Deve ter exatamente 1 parte a mais que a base, ou seja, um nível abaixo
  //     if (partesItem.length !== partesBase.length + 1) return false;

  //     return true;
  //   });
  // }


  // function encontrarServicosDentroDaReferencia(lista, referenciaSelecionada) {
  //   debugger;
  //   const refBase = normalizarReferencia(referenciaSelecionada);
  //   const primeiraParte = refBase.split('.')[0]; // ex: "08" ou "010"

  //   if (primeiraParte.length === 2) {
  //     return encontrarServicosReferenciaDoisDigitos(lista, referenciaSelecionada);
  //   } else {
  //     return encontrarServicosReferenciaTresDigitos(lista, referenciaSelecionada);
  //   }
  // }