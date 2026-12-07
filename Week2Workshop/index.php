<?php
require_once 'function.php';

$featuredCourses = [

    [
        "title" => "HTML",
        "description" => "Learn how to create websites using HTML.",
        "image" => "https://placehold.co/300x150?text=HTML",
        "alt" => "HTML Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "CSS",
        "description" => "Learn how to design websites using CSS.",
        "image" => "https://placehold.co/300x150?text=CSS",
        "alt" => "CSS Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "JavaScript",
        "description" => "Learn programming and make websites interactive.",
        "image" => "https://placehold.co/300x150?text=JavaScript",
        "alt" => "JavaScript Course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "PHP",
        "description" => "Learn server-side web development using PHP.",
        "image" => "https://placehold.co/300x150?text=PHP",
        "alt" => "PHP Course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ]

];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Student Learning Hub</h1>
        <p>Welcome to our learning website</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
    </nav>

    <section id="home">
        <h2>Welcome Students</h2>
        <p>This website provides useful learning materials for students.</p>
    </section>

    <div class="container">

        <main>

            <section id="courses">
                <h2>Our Courses</h2>

                <div class="courses">

                    <?php foreach ($featuredCourses as $course): ?>

                    <article>

                        <figure>
                            <img src="<?= $course["image"] ?>"
                                 alt="<?= $course["alt"] ?>">

                            <figcaption>
                                <?= $course["title"] ?> Course
                            </figcaption>
                        </figure>

                        <h3><?= $course["title"] ?></h3>

                        <p><?= $course["description"] ?></p>

                        <p>Level: <?= $course["category"]["Level"] ?></p>

                        <p>Length: <?= $course["category"]["Length"] ?></p>

                    </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section>
                <h2>Beginner Courses</h2>

                <div class="courses">

                    <?php foreach ($beginnerCourses as $course): ?>

                    <article>

                        <h3><?= $course["title"] ?></h3>

                        <p><?= $course["description"] ?></p>

                        <p>Level: <?= $course["category"]["Level"] ?></p>

                    </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section>
                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= $summary ?></li>

                    <?php endforeach; ?>

                </ul>

                <p>Total study time: <?= $totalWeeks ?> weeks</p>

            </section>

            <section id="resources">
                <h2>Learning Resources</h2>

                <p>Here are some useful learning websites:</p>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com">W3Schools</a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org">Khan Academy</a>
                    </li>
                </ul>

            </section>

        </main>

        <aside>
            <h2>Study Tips</h2>

            <ul>
                <li>Study every day</li>
                <li>Practice coding</li>
                <li>Take notes</li>
                <li>Ask questions</li>
            </ul>

        </aside>

    </div>

    <footer>
        <p>Student Learning Hub - 2026</p>
    </footer>

</body>
</html>