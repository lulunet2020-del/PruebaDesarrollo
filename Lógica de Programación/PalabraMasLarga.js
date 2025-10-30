    
    /**
   * Verifica la palabra mas larga en una oracion (linea 27)
   * 
   * @param {string} str oracion a verificar.(linea 27)
   * @returns {string} cadena con la palabra mas larga
   */
    
    
    //funcion flecha en ocaciones y segun contexto  por gusto ,rapido simple
  const palabraMasLarga = (palabra) => {
    
    //para que sea comodo, que todo lo compare minuscula y añadi una expresion regular
    const filtrado = palabra.toLowerCase().match(/[a-z0-9]+/g);
    
  
    if (!filtrado) {
      return "";
    }

    const sorted = filtrado.sort((a, b) => b.length - a.length);
    
    return sorted[0];
  };
  const DigitaLaOracion = "James esteban arias";
  const contarPalabras = palabraMasLarga(DigitaLaOracion);
  console.log(`Palabra mas larga en la oracion "${DigitaLaOracion}" es :`, contarPalabras);
