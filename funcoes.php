<?php

function validarCategoria($categoria)
{
    $categorias = ["Sedan", "SUV", "Hatch", "Pickup"];

    return in_array($categoria, $categorias, true);
}

function validarStatus($status)
{
    $statusPermitidos = ["Disponível", "Vendido", "Reservado"];

    return in_array($status, $statusPermitidos, true);
}

function validarAno($ano)
{
    return is_numeric($ano) &&
           $ano >= 1900 &&
           $ano <= date("Y") + 1;
}

function validarPreco($preco)
{
    return is_numeric($preco) && $preco > 0;
}

function validarQuilometragem($quilometragem)
{
    return is_numeric($quilometragem) && $quilometragem >= 0;
}