<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        $name,
        $label,
        $type = "text",
        $options = [],
        $required = false,
        $default = ""
    ) {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => (bool)$required,
            "default" => $default,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $label = $this->e($field["label"]);
            $options = $field["options"] ?? [];
            $req = !empty($field["required"]) ? " required" : "";
            $default = $field["default"] ?? "";

            echo '<tr><td><label>' . $label . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($default) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($options as $v => $optLabel) {
                        $selected = ((string)$v === (string)$default) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($optLabel) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    $first = true;
                    foreach ($options as $v => $optLabel) {
                        $checked = ((string)$v === (string)$default) ? " checked" : "";
                        $reqRadio = ($req !== "" && $first) ? " required" : "";
                        $first = false;
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"'
                            . $checked . $reqRadio . '> ' . $this->e($optLabel) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $defaults = is_array($default) ? array_map("strval", $default) : [];
                    foreach ($options as $v => $optLabel) {
                        $checked = in_array((string)$v, $defaults, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"'
                            . $checked . '> ' . $this->e($optLabel) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($default) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($default) . '"' . $req . '>';
                    break;
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table>';
        echo '</form>';
    }
}