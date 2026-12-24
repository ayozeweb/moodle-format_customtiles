@format @format_customtiles
Feature: Choose the layout and the theme of a Custom tiles course from thumbnails
  In order to know how my course will look before saving
  As a teacher
  I need to choose the layout and the visual theme from cards

  Background:
    Given the following config values are set as admin:
      | customskins | ocean\|Ocean\|light\|#0e7490 | format_customtiles |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | One      | teacher1@example.com |
    And the following "courses" exist:
      | fullname      | shortname | format      | numsections |
      | Secure coding | C1        | customtiles | 2           |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |

  Scenario: The layout and a theme of the administrator are saved
    Given I am on the "C1" "course editing" page logged in as "teacher1"
    And I should see "Site theme, based on \"Light\"."
    When I set the field "Learning path" to "1"
    And I set the field "Ocean" to "1"
    And I press "Save and display"
    Then ".fct-path" "css_element" should exist
    And I am on the "C1" "course editing" page
    And "input[name=layout][value=path][checked]" "css_element" should exist
    And "input[name=skin][value=ocean][checked]" "css_element" should exist

  @javascript
  Scenario: The layout is chosen with the keyboard
    Given I am on the "C1" "course editing" page logged in as "teacher1"
    And I expand all fieldsets
    When I set the field "Tiles" to "1"
    And I press the down key
    And I press the down key
    And I press "Save and display"
    Then ".fct-path" "css_element" should exist
