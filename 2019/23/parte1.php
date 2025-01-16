<?php

class intCodeComputer
{

    private $opcodes;

    private $pc;

    private $memory;
    private $opcode;

    private $addr_input;
    private $addr_relative;

    private $outputs;
    public $pauseReason;
    public $running;

    private $cfg;
    private $originalCode;

    public function __construct($code = '99')
    {
        $this->opcodes = array(
            1 => array('label' => 'add', 'count' => 3),
            2 => array('label' => 'mul', 'count' => 3),
            3 => array('label' => ' in', 'count' => 1),
            4 => array('label' => 'out', 'count' => 1),
            5 => array('label' => 'jit', 'count' => 2),
            6 => array('label' => 'jif', 'count' => 2),
            7 => array('label' => 'jls', 'count' => 3),
            8 => array('label' => 'jeq', 'count' => 3), 
            9 => array('label' => 'rel', 'count' => 1),
            99 => array('label' => 'die', 'count' => 0),
        );
        $this->memory = array();
        $this->pc = 0;

        $this->cfg['debug'] = false;
        $this->cfg['debug_id'] = 0;
        $this->cfg['pause_output'] = true;
        $this->cfg['input_autoresume'] = true;

        $this->opcode = $this->defaultOpcode();
        $this->addr_input = -1;
        $this->addr_relative = 0;

        $this->running = false;
        $this->pauseReason = '';

        $this->outputs = array();

        if (trim($code) != '') $this->load($code);
    }

    public function configure($array)
    {
        if (is_array($array) == false) return;
        foreach ($array as $key => $value) {
            $this->cfg[$key] = $value;
        }
    }
    public function load($code)
    {
        if (trim($code) == '') return;
        $i = 0;
        $values = explode(',', $code);
        foreach ($values as $value) {
            $s = trim($value);
            if ($s != '') {
                $this->memory[$i] = intval($s);
                $i++;
            }
        }
        $this->pc = 0;
        $this->originalCode = $code;
    }
    public function reset()
    {
        $this->addr_relative = 0;
        $this->addr_input = -1;
        $this->pauseReason = '';
        $this->running = false;
        $this->outputs = array();
        $this->load($this->originalCode);
    }

    public function export()
    {
        $export_data = [];
        $export_data['addr_input'] = $this->addr_input;
        $export_data['addr_relative'] = $this->addr_relative;
        $export_data['pauseReason'] = $this->pauseReason;
        $export_data['running'] = ($this->running == true) ? 1 : 0;
        $export_data['pc'] = $this->pc;
        $max_offset = 0;
        foreach ($this->memory as $i => $value) {
            if ($max_offset < $i) $max_offset = $i;
        }
        $text = '';
        for ($i = 0; $i <= $max_offset; $i++) {
            $nr = (isset($this->memory[$i]) == true) ? $this->memory[$i] : 0;
            $text .= ',' . $nr;
        }
        $text = trim($text, ',');
        $export_data['code'] = $text;
        return json_encode($export_data);
    }

    public function import($data)
    {
        $export_data = json_decode($data, true);
        $this->outputs = array();
        $this->addr_input = $export_data['addr_input'];
        $this->addr_relative = $export_data['addr_relative'];
        $this->pauseReason = $export_data['pauseReason'];
        $this->running = ($export_data['running'] == 1) ? true : false;
        $this->load($export_data['code']);
        $this->pc = $export_data['pc'];
    }

    private function defaultOpcode()
    {
        $opcode = new stdClass();
        $opcode->pc = 0;
        $opcode->value = 99;
        $opcode->a = array(-1, -1, -1);
        $opcode->m = array(0, 0, 0);
        $opcode->v = array(0, 0, 0);
        return $opcode;
    }

    public function set_value($address, $value)
    {
        $this->memory[$address] = $value;
    }

    public function get_value($address)
    {
        return (isset($this->memory[$address]) == true) ? $this->memory[$address] : 0;
    }

    public function input($value)
    {
        $this->memory[$this->addr_input] = $value;
        if ($this->cfg['debug'] == true) {
            echo str_pad($this->addr_input, 2, ' ', STR_PAD_LEFT) . ' INPUT ' . $value;
        }
        if ($this->cfg['input_autoresume'] == true) $this->run();
    }
    public function output()
    {
        if (count($this->outputs) == 0) return 0;
        $value = array_shift($this->outputs);
        return $value;
    }

    public function hasOutput()
    {
        return count($this->outputs) > 0 ? TRUE : FALSE;
    }

    private function get_counter_value()
    {
        $value = (isset($this->memory[$this->pc]) == TRUE) ? $this->memory[$this->pc] : 0;
        $this->pc++;
        return $value;
    }

    private function opcode_decode()
    {
        $value = $this->get_counter_value();
        if ($value < 0) die("Invalid opcode encountered at address " . ($this->pc - 1) . " : $value\n");
        $this->opcode->value = $value % 100;
        $value = intdiv($value, 100);
        $this->opcode->pc = $this->pc;
        for ($i = 0; $i < 3; $i++) {
            $j = 2 - $i;
            $this->opcode->a[$i] = -1;
            $this->opcode->v[$i] =  0;
            $this->opcode->m[$i] = $value % 10;
            $value = intdiv($value, 10);
        }
        $valid = false;
        foreach ($this->opcodes as $key => $value) {
            if ($this->opcode->value == $key) $valid = true;
        }
        if ($valid == false) die("Encountered invalid opcode at offset " . ($this->pc - 1) . "! [opcode=" . $this->opcode->value . "]\n");
        for ($i = 0; $i < $this->opcodes[$this->opcode->value]['count']; $i++) {
            $value = $this->get_counter_value();
            if ($this->opcode->m[$i] == 1) $this->opcode->v[$i] = $value;
            if (($this->opcode->m[$i] == 0) || ($this->opcode->m[$i] == 2)) {
                $this->opcode->a[$i] = $value + (($this->opcode->m[$i] == 2) ? $this->addr_relative : 0);
                $this->opcode->v[$i] = $this->get_value($this->opcode->a[$i]);
            }
        }
        if ($this->cfg['debug'] == true) {
            $text = "\n" . str_pad($this->cfg['debug_id'], 2, ' ', STR_PAD_LEFT) . ' ' .
                str_pad($this->opcode->pc, 6, ' ', STR_PAD_LEFT) . ' ' .
                str_pad($this->opcode->value, 2, ' ', STR_PAD_LEFT) . ' ' .
                str_pad($this->opcodes[$this->opcode->value]['label'], 6, ' ', STR_PAD_LEFT) . ' ' .
                'm=' . $this->opcode->m[0] . $this->opcode->m[1] . $this->opcode->m[2] . ' ' .
                'a=[ ';
            for ($i = 0; $i < 3; $i++) {
                $v = $this->opcode->a[$i];
                $text .= str_pad($v, 6, ' ', STR_PAD_LEFT) . ' ';
            }
            $text .= ' ] ' . 'v=[ ';
            for ($i = 0; $i < 3; $i++) {
                $v = $this->opcode->v[$i];
                $text .= str_pad($v > 99999999 ? dechex($v) : $v, 8, ' ', STR_PAD_LEFT) . ' ';
            }
            $text .= ' ]';
            echo $text;
        }
    }

    public function run()
    {
        if (count($this->memory) < 1) return;
        $this->running = true;
        $continue = true;
        while ($continue == true) {
            $this->opcode_decode();
            switch ($this->opcode->value) {
                case 1:
                    $a = $this->opcode->v[0];
                    $b = $this->opcode->v[1];
                    $this->set_value($this->opcode->a[2], $a + $b);
                    break;
                case 2:
                    $a = $this->opcode->v[0];
                    $b = $this->opcode->v[1];
                    $this->set_value($this->opcode->a[2], $a * $b);
                    break;
                case 3:
                    $this->pauseReason = 'input';
                    $this->addr_input = $this->opcode->a[0];
                    $continue = FALSE;
                    break;
                case 4:
                    array_push($this->outputs, $this->opcode->v[0]);
                    if ($this->cfg['pause_output'] == true) {
                        $this->pauseReason = 'output';
                        $continue = FALSE;
                    }
                    break;
                case 5:
                    if ($this->opcode->v[0] != 0) $this->pc = $this->opcode->v[1];
                    break;
                case 6:
                    if ($this->opcode->v[0] == 0) $this->pc = $this->opcode->v[1];
                    break;
                case 7:
                    $value = ($this->opcode->v[0] < $this->opcode->v[1]) ? 1 : 0;
                    $this->set_value($this->opcode->a[2], $value);
                    break;
                case 8:
                    $value = ($this->opcode->v[0] == $this->opcode->v[1]) ? 1 : 0;
                    $this->set_value($this->opcode->a[2], $value);
                    break;
                case 9:
                    $this->addr_relative += $this->opcode->v[0];
                    break;
                case 99:
                    $this->running = FALSE;
                    $continue = FALSE;
                    break;
                default:
                    $this->running = FALSE;
                    $continue = FALSE;
                    die('Invalid opcode value ' . $this->opcode->value . ' at address ' . ($this->pc - 1) . " \n");
            }
        }
    }
}

$code = file_get_contents('23/input.txt');
$robots = [];
$inputQueues = [];
for ($i = 0; $i < 50; $i++) {
    $robots[$i] = new intCodeComputer($code);
    $robots[$i]->configure(array('pause_output' => FALSE, 'debug' => FALSE));
    $robots[$i]->run();
    $robots[$i]->input($i);
    $inputQueues[$i] = [];
}

$part = 1;

$NAT_previous = [-1, -1];
$NAT_current  = [0, 0];
while (1 == 1) {

    for ($i = 0; $i < 50; $i++) {
        while ($robots[$i]->hasOutput() == true) {
            $address = $robots[$i]->output();
            $x = $robots[$i]->output();
            $y = $robots[$i]->output();
            if ($address == 255 && $part == 1) die("$y\n");
            if ($address == 255) {
                $NAT_current = [$x, $y];
            }
            if ($address >= 0 && $address < 50) array_push($inputQueues[$address], [$x, $y]);
        }
        if ($robots[$i]->pauseReason == 'input') {
            if (count($inputQueues[$i]) == 0) {
                $robots[$i]->input(-1);
            } else {
                $data = array_shift($inputQueues[$i]);
                $robots[$i]->input($data[0]);
                $robots[$i]->input($data[1]);
            }
        }
    }
    $is_idle = true;
    for ($i = 0; $i < 50; $i++) {
        if (count($inputQueues[$i]) > 0) $is_idle = false;
        if ($robots[$i]->hasOutput() == true) $is_idle = false;
    }
    if ($is_idle == true) {
        array_push($inputQueues[0], [$NAT_current[0], $NAT_current[1]]);
        if ($NAT_current[1] == $NAT_previous[1] && $part == 2) die("\nNAT twice in row: " . $NAT_current[1]);
        $NAT_previous = $NAT_current;
        $NAT_current = [0, 0];
    }
}
