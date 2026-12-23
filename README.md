# Analizador semántico de Pascal

Una instrucción puede respetar la sintaxis de Pascal y aun así asignar texto a una variable entera. El analizador detecta ese tipo de error antes de ejecutar el programa. Para hacerlo, consulta una tabla de símbolos que registra el tipo de cada identificador y el ámbito en el que se declaró.

[Analizar un programa en Pascal](https://analizador-semantico-de-pascal.onrender.com/)

[![Editor de código Pascal](capturas/vista.png)](https://analizador-semantico-de-pascal.onrender.com/)

[Ver el ejemplo en modo claro](capturas/modo-claro.png)

## Disponibilidad de la demo

La primera carga puede tardar cerca de un minuto si el servicio ha estado inactivo.

## Prueba con un programa de ejemplo

Inicia el servidor de PHP 8 desde la raíz del proyecto con `php -S 127.0.0.1:8000`. Abre [el editor](http://127.0.0.1:8000/) y prueba el ejemplo de [conversión de tipos](examples/correctos/01_PromocionTipos.pas). Después compara el resultado con el de [una variable sin declarar](examples/incorrectos/07_ErrorNoDeclarada.pas).

El análisis admite arreglos de una dimensión. La generación de código intermedio corresponde al [generador de código de tres direcciones](https://github.com/CyberPenguin777/generador-tac-pascal).

[Manual de usuario](docs/Manual%20de%20usuario%20-%20Analizador%20Pascal.pdf)

## Reglas de validación

### Tipado de datos (R1-R11)

| Código | Validación                            | Ejemplo                             |
| ------- | -------------------------------------- | ----------------------------------- |
| R1      | Compatibilidad en asignaciones         | `edad := 'texto'` → error           |
| R2      | Compatibilidad en operaciones aritméticas     | `3 + true` → error                  |
| R3      | Compatibilidad en operaciones relacionales     | `'abc' > 5` → error                 |
| R4      | Compatibilidad en operaciones lógicas         | `5 and true` → error                |
| R5      | Promoción integer → real             | `var r: real; r := 5` → válido       |
| R6      | Prohibición real → integer           | `var i: integer; i := 3.14` → error |
| R7      | Condiciones boolean en IF/WHILE/REPEAT | `if 42 then...` → error             |
| R8      | Control del bucle en números enteros           | `var r: real; for r := ...` → error |
| R9      | NOT solo con boolean                   | `not 5` → error                     |
| R10     | Negación solo con numéricos          | `-'texto'` → error                  |
| R11     | Tipo no reconocido en VAR              | `var x: entero;` → error            |

### Detección de ambigüedad (A1-A8)

| Código | Validación                   | Ejemplo                                                 |
| ------- | ----------------------------- | ------------------------------------------------------- |
| A1      | Declaración repetida en el mismo ámbito | `var x: integer; x: real;` → error                      |
| A2      | Ocultación de una variable externa        | `x` declarada en global y en bloque → advertencia           |
| A3      | Mismo nombre, diferente tipo  | `x: integer` (global) vs `x: real` (bloque) → advertencia |
| A4      | Variable no declarada         | `y := 10` (sin var y) → error                           |
| A5      | Variable no inicializada      | `writeln(x)` (x sin valor previo) → advertencia             |
| A6      | Variable nunca utilizada      | `var x: integer;` (nunca se usa) → advertencia              |
| A7      | Modificar variable FOR        | `for i := 1 to 10 do i := 5` → error                    |
| A8      | Contexto ambiguo              | Múltiples declaraciones del mismo nombre → advertencia       |

---

## Tabla de símbolos

La tabla de símbolos contiene los siguientes campos para cada identificador:

| Campo         | Descripción                | Ejemplo       |
| ------------- | --------------------------- | ------------- |
| Identificador | Nombre de la variable       | `resultado` |
| Tipo          | Tipo de dato declarado      | `real`      |
| Scope         | Alcance donde fue declarada | `global`    |
| Línea        | Línea de declaración      | `4`         |
| Inicializada  | ¿Se le asignó un valor?   | `Sí`       |
| Categoría    | Tipo de símbolo            | `variable`  |
| Usos          | Veces que fue referenciada  | `3`         |

---

## Tabla de compatibilidad de tipos

### Operaciones aritméticas

| Operación          | int y int | int y real | real y real |
| ------------------- | ---------- | ----------- | ------------ |
| `+`, `-`, `*` | → integer | → real     | → real      |
| `/`               | → real    | → real     | → real      |
| `div`, `mod`    | → integer | No          | No           |

### Operaciones relacionales

| Operación                                  | int y int | int y real | real y real | bool y bool |
| ------------------------------------------- | ---------- | ----------- | ------------ | ------------ |
| `=`, `<>`, `<`, `>`, `<=`, `>=` | → boolean | → boolean  | → boolean   | → boolean   |

### Asignaciones permitidas

| De \ A            | integer | real       | boolean | char | string |
| ----------------- | ------- | ---------- | ------- | ---- | ------ |
| **integer** | Sí      | Sí (conversión) | No      | No   | No     |
| **real**    | No      | Sí         | No      | No   | No     |
| **boolean** | No      | No         | Sí      | No   | No     |
| **char**    | No      | No         | No      | Sí   | Sí     |
| **string**  | No      | No         | No      | No   | Sí     |

---

## Gramática soportada

El analizador sintáctico reconoce estas construcciones de Pascal.

```
<programa>      ::= PROGRAM <id> [ ( <id_list> ) ] ; <uses>? <block> .
<uses>          ::= USES <id_list> ;
<block>         ::= <decl_part> <statement_part>
<decl_part>     ::= (<label_decl> | <const_decl> | <type_decl> | <var_decl> | <proc_decl> | <func_decl>)*
<const_decl>    ::= CONST (<id> = <expr> ;)+
<type_decl>     ::= TYPE (<id> = <type> ;)+
<var_decl>      ::= VAR (<id_list> : <type> ;)+
<proc_decl>     ::= PROCEDURE <id> [ ( <param_list> ) ] ; <block> ;
<func_decl>     ::= FUNCTION <id> [ ( <param_list> ) ] : <type_id> ; <block> ;
<param_list>    ::= [VAR|CONST] <id_list> : <type_id> (; [VAR|CONST] <id_list> : <type_id>)*
<type>          ::= <simple_type> | <array_type> | <string_type>
<simple_type>   ::= INTEGER | REAL | BOOLEAN | CHAR | STRING
<array_type>    ::= ARRAY [ <range> ] OF <type>
<string_type>   ::= STRING [ [ <int> ] ]
<statement_part>::= BEGIN <stmt_list> END
<stmt_list>     ::= <stmt> (; <stmt>)*
<stmt>          ::= <assign> | <proc_call> | <if> | <while> | <for> | <repeat> | <write> | <read> | <block>
<assign>        ::= <variable> := <expr>
<proc_call>     ::= <id> [ ( <expr_list> ) ]
<variable>      ::= <id> [ [ <expr> ] ]
<if>            ::= IF <expr> THEN <stmt> [ ELSE <stmt> ]
<while>         ::= WHILE <expr> DO <stmt>
<for>           ::= FOR <id> := <expr> (TO|DOWNTO) <expr> DO <stmt>
<repeat>        ::= REPEAT <stmt_list> UNTIL <expr>
<write>         ::= (WRITE|WRITELN) [ ( <write_args> ) ]
<read>          ::= (READ|READLN) [ ( <variable_list> ) ]
```

---


Lenguajes y Autómatas II, 2026
