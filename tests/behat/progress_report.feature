@format @format_customtiles
Feature: Progress report in Custom tiles courses
  In order to know what I have done and what is left
  As a student
  I need a report of my progress that I can print

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | One      | teacher1@example.com |
      | student1 | Student   | One      | student1@example.com |
    And the following "courses" exist:
      | fullname      | shortname | format       | numsections | enablecompletion |
      | Secure coding | C1        | customtiles  | 2           | 1                |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |
    And the following "activities" exist:
      | activity | name   | course | section | completion |
      | page     | Page A | C1     | 1       | 1          |
      | page     | Page B | C1     | 1       | 1          |

  @javascript
  Scenario: A student follows their progress in the course and in a section
    Given I am on the "Page A" "page activity" page logged in as "student1"
    And I toggle the manual completion state of "Page A"
    And I am on the "C1" "course" page
    When I click on "My progress" "link"
    Then I should see "Student One" in the ".fct-report__facts" "css_element"
    And I should see "50%" in the ".fct-report__total" "css_element"
    And I should see "Completed on" in the ".fct-report__activity:nth-child(1)" "css_element"
    And I should see "Not started" in the ".fct-report__activity:nth-child(2)" "css_element"
    And "Print or save as PDF" "button" should be visible
    And I click on ".fct-report__link" "css_element"
    And I should see "Follow-up report" in the ".fct-report__title" "css_element"
    And I click on "See the whole course" "link"
    And I should see "My progress" in the ".fct-report__title" "css_element"

  Scenario: A teacher is told which sections show no progress
    Given I am on the "C1" "course" page logged in as "teacher1"
    And I turn editing mode on
    And ".fct-notice" "css_element" should not exist
    And the following "activities" exist:
      | activity | name   | course | section |
      | page     | Page C | C1     | 2       |
    When I am on the "C1" "course" page
    Then I should see "Students see no progress in these sections" in the ".fct-notice" "css_element"
    And I click on "Set up completion" "link" in the ".fct-notice" "css_element"
    And I should see "Page C"
