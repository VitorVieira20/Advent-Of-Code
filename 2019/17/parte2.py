from queue import Queue
from collections import defaultdict

class IntCode:
    def __init__(self, program):
        self.q = Queue()
        self.automaton = self.run_intcode(program, self.q)
        self.fixed_input = None

    def run_intcode(self, program, q):
        p = defaultdict(int)
        for i, x in enumerate(program):
            p[i] = x
        ip = 0
        relative_base = 0

        def get_val(num, mode):
            if mode == '0':
                return p[num]
            elif mode == '1':
                return num
            elif mode == '2':
                return p[num + relative_base]

        def set_val(num, mode, val):
            if mode == '0':
                p[num] = val
            elif mode == '2':
                p[num + relative_base] = val

        while True:
            opcode = int(str(p[ip])[-2::])
            modes = str(p[ip])[:-2][::-1] + '00000'

    def put_input(self, x):
        self.q.put(x)

    def provide_fixed_input(self, v):
        self.provide_fixed_input = v

    def get_output(self):
        try:
            return next(self.automaton)
        except StopIteration:
            return None


# Código principal
with open('17/input.txt', 'r') as f:
    program = [int(x) for x in f.read().strip().split(',')]

grid = [[]]
intcode = IntCode(program)
while True:
    out = intcode.get_output()
    if out is None:
        break
    if out == 10:
        grid.append([])
    else:
        grid[-1].append(chr(out))

while not grid[-1]:
    del grid[-1]

print(grid)
for row in grid:
    print(''.join(row))

n = len(grid)
m = len(grid[0])

def get_nbrs(r, c):
    for delta in [(-1, 0), (1, 0), (0, -1), (0, 1)]:
        newr, newc = r + delta[0], c + delta[1]
        if 0 <= newr < n and 0 <= newc < m:
            yield (newr, newc)

total = 0
for i in range(n):
    for j in range(m):
        if grid[i][j] in '#<v^>' and all(grid[nbr[0]][nbr[1]] in '#<v^>' for nbr in get_nbrs(i, j)):
            total += i * j

print(total)


program[0] = 2
intcode = IntCode(program)

for _ in range((m + 1) * n + 1):
    out = intcode.get_output()


move_routine = 'A,B,A,C,A,B,C,A,B,C'
A = 'R,8,R,10,R,10'
B = 'R,4,R,8,R,10,R,12'
C = 'R,12,R,4,L,12,L,12'

for char in move_routine:
    intcode.put_input(ord(char))
intcode.put_input(10)


for char in A:
    intcode.put_input(ord(char))
intcode.put_input(10)


for char in B:
    intcode.put_input(ord(char))
intcode.put_input(10)


for char in C:
    intcode.put_input(ord(char))
intcode.put_input(10)
intcode.put_input(ord('n'))
intcode.put_input(10)

out = []
while True:
    dust = intcode.get_output()
    if dust is None:
        break
    print(dust)
