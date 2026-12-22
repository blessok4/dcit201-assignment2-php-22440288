<?php declare(strict_types=1);
// Okley Bless Odai | 22440288 | Question 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (preg_match('/\A\d{8}\z/', $studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must contain exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (
            preg_match('/\A[A-Z]{4} \d{3}\z/', $courseCode) !== 1
            || !is_finite($score)
            || $score < 0
            || $score > 100
            || array_key_exists($courseCode, $this->scores)
        ) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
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

$record = new StudentRecord('22440288', 'Okley Bless Odai');
$record->setName('  Okley Bless Odai  ');
echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;
echo 'Added DCIT 201 (82.5): ' . ($record->addScore('DCIT 201', 82.5) ? 'yes' : 'no') . PHP_EOL;
echo 'Added MATH 123 (74): ' . ($record->addScore('MATH 123', 74.0) ? 'yes' : 'no') . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Rejected score above 100: ' . (!$record->addScore('DCIT 202', 105.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Rejected score below 0: ' . (!$record->addScore('DCIT 202', -1.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Rejected non-finite score: ' . (!$record->addScore('DCIT 202', NAN) ? 'yes' : 'no') . PHP_EOL;
echo 'Rejected duplicate course: ' . (!$record->addScore('DCIT 201', 90.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Rejected malformed course: ' . (!$record->addScore('dcit 203', 65.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'Grades: DCIT 201 = ' . $record->getGrade('DCIT 201')
    . ', MATH 123 = ' . $record->getGrade('MATH 123')
    . ', missing course = ' . $record->getGrade('DCIT 999') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo 'Empty name rejected: ' . $exception->getMessage() . PHP_EOL;
}

try {
    $record->scores = [];
} catch (Error $error) {
    echo 'External score access rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '12345678';
} catch (Error $error) {
    echo 'Student ID change rejected: ' . $error->getMessage() . PHP_EOL;
}

    try {
        new StudentRecord('1234', 'Invalid ID');
    } catch (InvalidArgumentException $exception) {
        echo 'Invalid student ID rejected: ' . $exception->getMessage() . PHP_EOL;
    }

    $emptyRecord = new StudentRecord('12345678', 'No scores yet');
    echo 'Average with no scores: ' . number_format($emptyRecord->getAverage(), 2) . PHP_EOL;
