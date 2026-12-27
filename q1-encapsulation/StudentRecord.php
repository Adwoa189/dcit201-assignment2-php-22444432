<?php
// Name: Agyei Christabel Adwoa| Student ID: 22444432 | Question 1
declare(strict_types=1);                 // be strict about data types

class StudentRecord
{
    private array $scores = [];          // only this class can touch it

    public function __construct(         // runs on "new"
        public readonly string $studentId,   // can't be changed later
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/D', $studentId)) {   // exactly 8 digits?
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);             // cut outer spaces
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;             // $this = this student
    }

    public function getName(): string { return $this->name; }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode)) return false; // like DCIT 201
        if ($score < 0 || $score > 100) return false;      // || means "or"
        if (isset($this->scores[$courseCode])) return false; // already added
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;   // null if missing
    }

    public function getCourseCount(): int { return count($this->scores); }

    public function getAverage(): float
    {
        if ($this->getCourseCount() === 0) return 0.0;
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        return match (true) {            // first true line wins
            $score === null => 'N/A',
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}