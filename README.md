# Analizador semántico de Pascal

Una instrucción puede respetar la sintaxis de Pascal y aun así asignar texto a una variable entera. El analizador detecta ese tipo de error antes de ejecutar el programa. Para hacerlo, consulta una tabla de símbolos que registra el tipo de cada identificador y el ámbito en el que se declaró.

[Analizar un programa en Pascal](https://analizador-semantico-de-pascal.onrender.com/)

Tras un periodo de inactividad, Render puede tardar cerca de un minuto en iniciar la aplicación. Deja la pestaña abierta mientras carga.

[![Editor de código Pascal](capturas/vista.png)](https://analizador-semantico-de-pascal.onrender.com/)

[Ver el ejemplo en modo claro](capturas/modo-claro.png)

## Primera prueba

Copia el [ejemplo de conversión de tipos](examples/correctos/01_PromocionTipos.pas) en el editor y pulsa **Analizar**. La asignación `decimal := entero` es válida porque una variable de tipo `real` admite un valor entero.

En el [ejemplo de variable sin declarar](examples/incorrectos/07_ErrorNoDeclarada.pas), el nombre `extra` aparece en una asignación y después en `writeln`. Ambos mensajes tienen el mismo origen. Si querías usar la variable ya declarada, sustituye las dos apariciones de `extra` por `oficial`.

El análisis comprueba las reglas del lenguaje sin ejecutar el programa. Para ver cómo se traduce una expresión, abre el [generador de código de tres direcciones](https://github.com/CyberPenguin777/generador-tac-pascal).

## Ejecución local

Desde la raíz del repositorio, inicia el servidor con PHP 8.

```sh
php -S 127.0.0.1:8000
```

Abre [el editor local](http://127.0.0.1:8000/). El [manual de usuario en PDF](docs/Manual%20de%20usuario%20-%20Analizador%20Pascal.pdf) explica cómo corregir un diagnóstico. La [presentación](assets/presentation/presentacion.html) incluye ejercicios para practicar.

## Reglas de validación

Los códigos de las tablas identifican las reglas en el [analizador semántico](core/semanticAnalyzer.php). La interfaz muestra el mensaje y la línea donde se detectó el problema.

### Tipos de datos

| Regla | Qué se comprueba | Ejemplo |
| --- | --- | --- |
| R1 | El destino admite el valor asignado. | Una variable entera rechaza `'texto'`. |
| R2 | Los operandos admiten la operación aritmética. | `3 + true` es inválido. |
| R3 | Los valores se pueden comparar. | `'abc' > 5` mezcla texto y número. |
| R4 | Los operadores lógicos reciben valores booleanos. | `5 and true` es inválido. |
| R5 | Un entero se puede asignar a un real. | `r := 5` es válido si `r` es real. |
| R6 | Un real requiere conversión para guardarse como entero. | `i := 3.14` falla si `i` es entero. |
| R7 | Las condiciones de `if`, `while` y `until` deben ser booleanas. | `if 42 then` carece de una condición válida. |
| R8 | El contador de un ciclo `for` debe ser entero. | Una variable de tipo `real` no sirve como contador. |
| R9 | `not` requiere un booleano. | `not 5` es inválido. |
| R10 | El signo menos requiere un número. | `-'texto'` es inválido. |
| R11 | El tipo declarado debe ser reconocible. | Usa `integer` en lugar de `entero`. |

### Declaraciones y uso de variables

| Regla | Situación | Diagnóstico |
| --- | --- | --- |
| A1 | El mismo nombre se declara dos veces en un ámbito. | Error de redeclaración. |
| A2 | El nombre aparece en distintos ámbitos. | Este analizador lo marca como error de ambigüedad. |
| A3 | Las declaraciones de distintos ámbitos tienen tipos diferentes. | Se añade un error de tipo. |
| A4 | Se usa un nombre sin declaración visible. | Error de variable no declarada. |
| A5 | Se lee una variable antes de asignarle un valor. | Advertencia. |
| A6 | El programa nunca lee la variable. | La advertencia distingue si recibió un valor. |
| A7 | El cuerpo de un `for` modifica el contador. | Error de asignación. |
| A8 | Una referencia se resuelve en un ámbito externo. | El código revisa los ámbitos sin emitir otro mensaje por esta comprobación. |

## Tabla de símbolos

Busca el **identificador** en la tabla y revisa su **ámbito** para saber qué declaración corresponde a la expresión. La columna **Línea** indica dónde se declaró. **Tipo** describe los valores que admite y **Categoría** distingue, por ejemplo, una variable de una constante.

**Inicializado** indica si el analizador registró una asignación. **Usos** cuenta las referencias que detectó durante el análisis. Una sola referencia dentro de un ciclo puede dar lugar a muchas lecturas al ejecutar el programa.

## Compatibilidad de tipos

Cada tipo básico admite valores de su propio tipo. También se permite asignar `integer` a `real` y `char` a `string`. Las conversiones inversas requieren atención porque pueden perder información.

| Operación | Operandos admitidos | Resultado |
| --- | --- | --- |
| `+`, `-`, `*` numéricos | Dos enteros o una combinación con reales | `integer` si ambos son enteros y `real` en los demás casos |
| `/` | Números | `real`, incluso al dividir dos enteros |
| `div`, `mod` | Dos enteros | `integer` |
| `+` para concatenar | Cadenas o caracteres | `string` |
| `and`, `or` | Dos booleanos | `boolean` |

Las comparaciones válidas devuelven `boolean`. Los números admiten los seis operadores relacionales. Entre dos booleanos o dos cadenas se permiten `=` y `<>`. Entre dos caracteres también se admiten `<` y `>`.

## Gramática del analizador

Este extracto resume las construcciones del [analizador sintáctico](core/parser.php). Los corchetes indican elementos opcionales. Cuando forman parte del código Pascal aparecen entre comillas. El analizador admite arreglos de una dimensión. Lee la cláusula `uses` sin cargar unidades y omite el contenido de la sección `type`.

```text
<programa>      ::= [ PROGRAM <id> [ ( <id_list> ) ] ; ] [ <uses> ] <block> .
<uses>          ::= USES <id_list> ;
<block>         ::= <decl_part> <statement_part>
<decl_part>     ::= (<const_decl> | <type_decl> | <var_decl> | <proc_decl> | <func_decl>)*
<const_decl>    ::= CONST (<id> = <expr> ;)+
<type_decl>     ::= TYPE (<id> = <type> ;)+
<var_decl>      ::= VAR (<id_list> : <type> ;)+
<proc_decl>     ::= PROCEDURE <id> [ ( <param_list> ) ] ; <block> ;
<func_decl>     ::= FUNCTION <id> [ ( <param_list> ) ] : <type_id> ; <block> ;
<param_list>    ::= [VAR|CONST] <id_list> : <type_id> (; [VAR|CONST] <id_list> : <type_id>)*
<type>          ::= <simple_type> | <array_type> | <string_type>
<simple_type>   ::= INTEGER | REAL | BOOLEAN | CHAR | STRING
<array_type>    ::= ARRAY "[" <range> "]" OF <type>
<string_type>   ::= STRING [ "[" <int> "]" ]
<statement_part>::= BEGIN <stmt_list> END
<stmt_list>     ::= <stmt> (; <stmt>)*
<stmt>          ::= <assign> | <proc_call> | <if> | <while> | <for> | <repeat> | <write> | <read> | <statement_part>
<assign>        ::= <variable> := <expr>
<proc_call>     ::= <id> [ ( <expr_list> ) ]
<variable>      ::= <id> [ "[" <expr> "]" ]
<if>            ::= IF <expr> THEN <stmt> [ ELSE <stmt> ]
<while>         ::= WHILE <expr> DO <stmt>
<for>           ::= FOR <id> := <expr> (TO|DOWNTO) <expr> DO <stmt>
<repeat>        ::= REPEAT <stmt_list> UNTIL <expr>
<write>         ::= (WRITE|WRITELN) [ ( <write_args> ) ]
<read>          ::= (READ|READLN) [ ( <variable_list> ) ]
```

Lenguajes y Autómatas II, 2026.
