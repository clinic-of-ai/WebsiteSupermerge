import React from 'react'
import './Navbar1.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Navbar1 () {
	return (
		<div className='Navbar1_Navbar1'>
			<div className='Container'>
				<div className='Column'>
					<div className='logo'>
						<img className='Vector' src = {ImgAsset.Navbar1_Vector} />
						<img className='Vector_1' src = {ImgAsset.Navbar1_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Navbar1_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Navbar1_Vector_3} />
					</div>
				</div>
				<div className='Column_1'>
					<div className='Column_2'>
						<span className='LinkOne'>Link One</span>
						<span className='LinkTwo'>Link Two</span>
						<span className='LinkThree'>Link Three</span>
						<div className='NavLinkDropdown'>
							<span className='LinkFour'>Link Four</span>
							<div className='ChevronDown'>
								<img className='Vector_4' src = {ImgAsset.Navbar1_Vector_4} />
							</div>
						</div>
					</div>
					<div className='Column_3'>
						<undefined className='Button'/>
						<undefined className='Button_1'/>
					</div>
				</div>
			</div>
		</div>
	)
}