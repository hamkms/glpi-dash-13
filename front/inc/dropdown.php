<?php

// Shared dropdown() helper — previously duplicated verbatim across
// front/graphs/graf_*.php and front/{metrics,tickets}/select_ent.php.
// Visible variants (select_grupo, rel_tecnicos, rel_tickets*, inc/functions.php)
// intentionally keep their own definitions.

if (!function_exists('dropdown')) {

    function dropdown( $name, array $options, $selected=null )
    {
        /*** begin the select ***/
        $dropdown = '<select style="width: 300px; height: 27px;" autofocus onChange="javascript: document.form1.submit.focus()" name="'.$name.'" id="'.$name.'">'."\n";

        $selected = $selected;
        /*** loop over the options ***/
        foreach( $options as $key=>$option )
        {
            /*** assign a selected value ***/
            $select = $selected==$key ? ' selected' : null;

            /*** add each option to the dropdown ***/
            $dropdown .= '<option value="'.htmlescape($key).'"'.$select.'>'.htmlescape($option).'</option>'."\n";
        }

        /*** close the select ***/
        $dropdown .= '</select>'."\n";

        /*** and return the completed dropdown ***/
        return $dropdown;
    }
}