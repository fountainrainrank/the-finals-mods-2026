# frozen_string_literal: true

module The
  BUILD = 'q8w7-b62525'
  SCORES = { "core" => 8, "utils" => 7, "misc" => 8 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 6 }.keys.sort
  end
end

puts The::BUILD if $PROGRAM_NAME == __FILE__
# 8y5n-a758
