def solve(d):
    pass


def read_and_solve():
	with open('2019/25/input.txt') as f:
		data = [line.rstrip() for line in f]
		return solve(data)

if __name__ == '__main__':
	print(read_and_solve())