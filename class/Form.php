<?php
/**
 * Class library Form
 * Menghasilkan form HTML secara dinamis.
 * Pengembangan (Latihan 2 & Pengayaan B):
 * - tipe date dan email
 * - atribut required
 * - nilai default (default) dan nilai terisi (setValues) agar input tidak hilang saat validasi gagal
 * - pesan error per field (setErrors)
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attrs (opsional):
     *   "required" => true/false
     *   "default"  => nilai awal (string, atau array untuk checkbox)
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "required" => !empty($attrs["required"]),
            "default" => $attrs["default"] ?? ""
        ];
    }

    // Mengisi nilai field (dari $_POST atau data database)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan error per field, contoh: ["judul" => "Judul wajib diisi"]
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function valueOf($field)
    {
        return $this->values[$field["name"]] ?? $field["default"];
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $this->valueOf($field);
            $req = $field["required"] ? ' required' : '';
            $star = $field["required"] ? ' <span class="wajib">*</span>' : '';

            echo '<tr><td><label>' . $this->e($field["label"]) . $star . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    echo '<option value="">-- Pilih --</option>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $checked = is_array($value) ? array_map('strval', $value) : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    // Password tidak pernah diisi ulang demi keamanan
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                case "email":
                    echo '<input type="' . $field["type"] . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
            }

            if (isset($this->errors[$field["name"]])) {
                echo '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
