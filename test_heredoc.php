<?php
// test heredoc
$rawData = <<<'DATA'
B. The excipients reduce the possibility of the API irritating the body
C. The API and the excipients each exert a pharmacological effect
D. The API is too potent to use undiluted

Answer: C

Explanation: test
DATA;

echo strlen($rawData);
