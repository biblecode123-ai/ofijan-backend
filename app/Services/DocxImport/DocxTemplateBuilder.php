<?php

namespace App\Services\DocxImport;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

/**
 * Builds the official Ofijan Word template.
 *
 * The template is generated rather than shipped as a binary so it can never
 * drift from the parser: every example it contains is written in the syntax
 * QuestionSetExtractor actually understands.
 */
class DocxTemplateBuilder
{
    public const FILENAME = 'Ofijan-Question-Import-Template.docx';

    public function build(): PhpWord
    {
        $word = new PhpWord();
        $word->setDefaultFontName('Calibri');
        $word->setDefaultFontSize(11);

        $word->addParagraphStyle('OfijanTitle', [
            'alignment' => Jc::CENTER,
            'spaceAfter' => 60,
        ]);
        $word->addParagraphStyle('OfijanSection', [
            'spaceBefore' => 240,
            'spaceAfter' => 120,
        ]);
        $word->addParagraphStyle('OfijanNote', [
            'spaceAfter' => 100,
        ]);

        $word->addFontStyle('OfijanBrand', ['bold' => true, 'size' => 24, 'color' => '123B6D']);
        $word->addFontStyle('OfijanSubtitle', ['size' => 11, 'color' => '5A6B82']);
        $word->addFontStyle('OfijanHeading', ['bold' => true, 'size' => 14, 'color' => '123B6D']);
        $word->addFontStyle('OfijanLabel', ['bold' => true]);

        $section = $word->addSection();

        $section->addText('OFIJAN', 'OfijanBrand', 'OfijanTitle');
        $section->addText('Bulk Question Import Template', 'OfijanSubtitle', 'OfijanTitle');
        $section->addText('Online Examination System', 'OfijanSubtitle', 'OfijanTitle');

        $this->instructions($section);
        $this->questionExamples($section);
        $this->passageExample($section);
        $this->closingNotes($section);

        return $word;
    }

    private function instructions($section): void
    {
        $section->addText('How to use this template', 'OfijanHeading', 'OfijanSection');

        $steps = [
            'Write one question per numbered item. Start every question with its number: "1.", "1)", "Q1." or "Question 1:".',
            'Put each answer option on its own line, starting with its letter: "A.", "B.", "C.", "D.".',
            'After each question, state the answer key and metadata using these exact labels, one per line: Correct Answer, Points, Difficulty, Question Type, Explanation.',
            'Question Type must be one of: Multiple Choice, True/False, Matching, Fill in the Blank, Essay. When it is omitted the system infers it and asks you to confirm.',
            'Difficulty must be Easy, Medium or Hard. When Points is omitted the question defaults to 1 mark and is flagged for review.',
            'For matching questions use "Column A:" and "Column B:" blocks, then list the matches as "1 - C", "2 - B".',
            'For reading passages write "PASSAGE 1: Read the passage and answer Questions 1-5." followed by the passage text, then the questions. Every question after a passage belongs to it until the next passage or section.',
            'Use "SECTION A: MULTIPLE CHOICE" (or a Word Heading 1/2 style) to organise questions into parts. The heading becomes the exam section.',
            'Paste images directly into the document and keep captions on their own line ("Figure 1: ..."). Images are attached to the question or passage they sit in.',
            'Tables are preserved; you may also put options in a table with the letter in the first column and the text in the second.',
            'Do not use headers, footers or text boxes for question content, and do not number questions twice.',
        ];

        foreach ($steps as $index => $step) {
            $section->addListItem($step, 0, null, ['listType' => \PhpOffice\PhpWord\Style\ListItem::TYPE_NUMBER]);
        }

        $section->addText(
            'Nothing is saved to the examination until you review the extracted questions and approve them.',
            'OfijanLabel',
            'OfijanNote',
        );
    }

    private function questionExamples($section): void
    {
        $section->addText('SECTION A: MULTIPLE CHOICE', 'OfijanHeading', 'OfijanSection');

        $this->question($section, [
            '1. What is the primary function of an operating system?',
            'A. To manage computer hardware and software resources.',
            'B. To manufacture computer processors.',
            'C. To create computer hardware.',
            'D. To design websites.',
            'Correct Answer: A',
            'Points: 2',
            'Difficulty: Easy',
            'Question Type: Multiple Choice',
            'Explanation: An operating system manages computer hardware and software resources and provides services to applications.',
        ]);

        $this->question($section, [
            'Question 2. An operating system manages computer memory.',
            'Correct Answer: True',
            'Points: 1',
            'Difficulty: Easy',
            'Question Type: True/False',
        ]);

        $this->question($section, [
            '3. Match the following operating system components with their functions.',
            'Column A:',
            '1. CPU Scheduler',
            '2. Memory Manager',
            '3. File System',
            'Column B:',
            'A. Organizes and manages files.',
            'B. Allocates and manages memory.',
            'C. Determines which process uses the CPU.',
            'Correct Answers:',
            '1 - C',
            '2 - B',
            '3 - A',
            'Points: 3',
            'Difficulty: Medium',
            'Question Type: Matching',
        ]);

        $this->question($section, [
            '4. The main component responsible for managing computer resources is called the ________.',
            'Correct Answer: Operating System',
            'Points: 2',
            'Difficulty: Easy',
            'Question Type: Fill in the Blank',
        ]);

        $section->addText('SECTION B: ESSAY', 'OfijanHeading', 'OfijanSection');

        $this->question($section, [
            '5. Explain the major functions of an operating system.',
            'Points: 10',
            'Difficulty: Hard',
            'Question Type: Essay',
            'Expected Answer: An explanation of process management, memory management, file management, device management and security.',
        ]);
    }

    private function passageExample($section): void
    {
        $section->addText('Reading passages', 'OfijanHeading', 'OfijanSection');
        $section->addText(
            'A passage is shared by every question written under it until the next passage or section heading. '
            . 'Number the questions it covers in the passage line so the system can confirm the link.',
            null,
            'OfijanNote',
        );

        $this->question($section, [
            'PASSAGE 1: Read the following passage and answer Questions 6-7.',
            'An operating system (OS) is system software that manages computer hardware and software resources. '
            . 'It schedules processes, allocates memory, organises files and controls devices, while providing '
            . 'common services for application programs.',
            '6. What is the main idea of the passage?',
            'A. An operating system coordinates hardware and software resources.',
            'B. An operating system is a spreadsheet application.',
            'C. An operating system is a programming language.',
            'D. An operating system is a network cable.',
            'Correct Answer: A',
            'Question Type: Multiple Choice',
            'Points: 2',
            'Difficulty: Easy',
            '7. According to the passage, name two resources an operating system manages.',
            'Correct Answer: memory and files',
            'Question Type: Fill in the Blank',
            'Points: 2',
            'Difficulty: Medium',
        ]);
    }

    private function closingNotes($section): void
    {
        $section->addText('Before you upload', 'OfijanHeading', 'OfijanSection');

        foreach ([
            'Save the document as .docx (Word 2007 or newer).',
            'Keep the file under 20 MB.',
            'Check that every question has an answer key — questions without one are flagged, not guessed.',
            'Upload from the examination\'s Questions tab, then review, correct and approve what was detected.',
        ] as $note) {
            $section->addListItem($note, 0, null, ['listType' => \PhpOffice\PhpWord\Style\ListItem::TYPE_BULLET_FILLED]);
        }
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function question($section, array $lines): void
    {
        foreach ($lines as $line) {
            $isLabel = (bool) preg_match('/^(Correct Answer|Correct Answers|Points|Difficulty|Question Type|Explanation|Expected Answer):/i', $line);
            $section->addText($line, $isLabel ? 'OfijanLabel' : null, null);
        }

        $section->addTextBreak(1);
    }
}
