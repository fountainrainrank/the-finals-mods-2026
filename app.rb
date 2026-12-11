# frozen_string_literal: true

module The
  BUILD = 'q8w7-b62525'
  SCORES = { "core" => 7, "utils" => 9, "misc" => 2 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 5 }.keys.sort
  end
end

puts The::BUILD if $PROGRAM_NAME == __FILE__
# gnw3-9988
